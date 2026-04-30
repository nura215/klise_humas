<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        ['search' => $search, 'sort' => $sort, 'direction' => $direction] = $this->resolveListingState($request);

        $users = $this->buildListingQuery($search, $sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function downloadAccounts(Request $request): BinaryFileResponse
    {
        ['search' => $search, 'sort' => $sort, 'direction' => $direction] = $this->resolveListingState($request);

        $users = $this->buildListingQuery($search, $sort, $direction)->get();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray([
            ['Nama', 'Nama Media', 'Email', 'Password', 'Status Password'],
        ]);

        foreach ($users as $user) {
            $sheet->fromArray([
                [
                    $user->name,
                    $user->media_name ?? '',
                    $user->email,
                    $user->temporary_password ?? '',
                    $user->must_change_password ? 'Password sementara aktif' : 'Sudah diganti user',
                ],
            ], null, 'A'.($sheet->getHighestDataRow() + 1));
        }

        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'klise-user-accounts-');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        return response()->download(
            $tempFile,
            'akun-wartawan-klise-'.now()->format('Ymd_His').'.xlsx',
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function uploadExcel(): View
    {
        return view('admin.users.upload_excel');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->createUserRules());
        $temporaryPassword = $this->generateTemporaryPassword();

        User::create([
            'name' => $validated['name'],
            'media_name' => $validated['media_name'] ?: null,
            'email' => $validated['email'],
            'role' => UserRole::Wartawan->value,
            'password' => Hash::make($temporaryPassword),
            'temporary_password' => $temporaryPassword,
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan. Password sementara sudah dibuat otomatis.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate($this->updateUserRules($user));

        $payload = [
            'name' => $validated['name'],
            'media_name' => $validated['media_name'] ?: null,
            'email' => $validated['email'],
        ];

        $user->update($payload);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function updatePassword(User $user): RedirectResponse
    {
        $temporaryPassword = $this->generateTemporaryPassword();

        $user->update([
            'password' => Hash::make($temporaryPassword),
            'temporary_password' => $temporaryPassword,
            'must_change_password' => true,
        ]);

        return back()->with('success', "Password sementara untuk {$user->name} berhasil dibuat ulang.");
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $filePath = $request->file('excel_file')->getRealPath();
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $headerMap = [];

        for ($column = 1; $column <= $highestColumnIndex; $column++) {
            $rawHeader = (string) $sheet->getCell([$column, 1])->getValue();
            $normalizedHeader = $this->normalizeHeader($rawHeader);

            if ($normalizedHeader !== '') {
                $headerMap[$normalizedHeader] = $column;
            }
        }

        $requiredHeaders = ['name', 'email'];

        foreach ($requiredHeaders as $requiredHeader) {
            if (! array_key_exists($requiredHeader, $headerMap)) {
                return back()->with('error', "Kolom {$requiredHeader} wajib ada di file Excel.");
            }
        }

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($sheet, $highestRow, $headerMap, &$created, &$updated): void {
            for ($row = 2; $row <= $highestRow; $row++) {
                $email = trim((string) $this->sheetValue($sheet, $headerMap, 'email', $row));
                $name = trim((string) $this->sheetValue($sheet, $headerMap, 'name', $row));

                if ($email === '' && $name === '') {
                    continue;
                }

                if ($email === '' || $name === '') {
                    continue;
                }

                $mediaName = trim((string) $this->sheetValue($sheet, $headerMap, 'media_name', $row));
                $temporaryPassword = $this->generateTemporaryPassword();

                $user = User::where('email', $email)->first();

                if ($user) {
                    $user->update([
                        'name' => $name,
                        'media_name' => $mediaName !== '' ? $mediaName : null,
                        'role' => UserRole::Wartawan->value,
                        'password' => Hash::make($temporaryPassword),
                        'temporary_password' => $temporaryPassword,
                        'must_change_password' => true,
                    ]);

                    $updated++;

                    continue;
                }

                User::create([
                    'name' => $name,
                    'media_name' => $mediaName !== '' ? $mediaName : null,
                    'email' => $email,
                    'role' => UserRole::Wartawan->value,
                    'password' => Hash::make($temporaryPassword),
                    'temporary_password' => $temporaryPassword,
                    'must_change_password' => true,
                ]);

                $created++;
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Import selesai. {$created} user baru ditambahkan, {$updated} user diperbarui.");
    }

    public function downloadTemplate(): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray([
            ['Nama', 'Nama Media', 'Email'],
            ['Nama Wartawan', 'Nama Media', 'email@domain.com'],
        ]);

        foreach (range('A', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'klise-users-template-');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        return response()->download(
            $tempFile,
            'template-user-klise.xlsx',
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Akun yang sedang aktif tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function createUserRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'media_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function updateUserRules(User $user): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'media_name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];
    }

    /**
     * @return array{search: string, sort: string, direction: string}
     */
    private function resolveListingState(Request $request): array
    {
        $search = trim((string) $request->string('q'));
        $sort = (string) $request->string('sort', 'name');
        $direction = strtolower((string) $request->string('direction', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sortableColumns = $this->sortableColumns();

        if (! array_key_exists($sort, $sortableColumns)) {
            $sort = 'name';
            $direction = 'asc';
        }

        return [
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ];
    }

    private function buildListingQuery(string $search, string $sort, string $direction): Builder
    {
        $sortableColumns = $this->sortableColumns();

        return User::query()
            ->where('role', '!=', UserRole::Admin->value)
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $userQuery) use ($search): void {
                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('media_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy($sortableColumns[$sort], $direction);
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'name' => 'name',
            'media_name' => 'media_name',
            'email' => 'email',
        ];
    }

    private function normalizeHeader(string $header): string
    {
        $header = Str::of($header)
            ->lower()
            ->trim()
            ->replace([' ', '-'], '_')
            ->toString();

        return match ($header) {
            'nama', 'nama_user', 'nama_lengkap' => 'name',
            'nama_media', 'media', 'media_name' => 'media_name',
            'email' => 'email',
            default => $header,
        };
    }

    /**
     * @param  array<string, int>  $headerMap
     */
    private function sheetValue(mixed $sheet, array $headerMap, string $header, int $row): mixed
    {
        if (! array_key_exists($header, $headerMap)) {
            return null;
        }

        return $sheet->getCell([$headerMap[$header], $row])->getFormattedValue();
    }

    private function generateTemporaryPassword(int $length = 4): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
        $maxIndex = strlen($characters) - 1;
        $password = '';

        for ($index = 0; $index < $length; $index++) {
            $password .= $characters[random_int(0, $maxIndex)];
        }

        return $password;
    }
}
