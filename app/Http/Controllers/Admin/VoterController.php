<?php

namespace App\Http\Controllers\Admin;

use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoterController extends Controller
{
    /**
     * Display the voters management page.
     */
    public function index(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $search = trim((string) $request->query('search', ''));

        $votersQuery = Voter::query();

        if ($search !== '') {
            $like = '%' . $search . '%';
            $votersQuery->where(function ($q) use ($like) {
                $q->where('student_id', 'like', $like)
                  ->orWhere('department', 'like', $like)
                  ->orWhere('code', 'like', $like);
            });
        }

        $voters = $votersQuery->orderBy('voter_id')->get();

        $totalVoters  = (int) Voter::count();
        $pendingVoters = (int) Voter::where('status', 'pending')->count();
        $doneVoters   = (int) Voter::where('status', 'done')->count();

        return view('admin.voters', [
            'first_name'    => session('first_name', ''),
            'last_name'     => session('last_name', ''),
            'voters'        => $voters,
            'search'        => $search,
            'total_voters'  => $totalVoters,
            'pending_voters' => $pendingVoters,
            'done_voters'   => $doneVoters,
            'message'       => session('message', ''),
            'message_type'  => session('message_type', ''),
        ]);
    }

    /**
     * Display the ballot selections made by one voter.
     */
    public function detail(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $studentId = trim((string) $request->query('student_id', ''));

        if ($studentId === '') {
            return redirect()
                ->route('admin.voters.index')
                ->with('message', 'Please select a voter to view their vote details.')
                ->with('message_type', 'error');
        }

        $voter = Voter::where('student_id', $studentId)->first();

        if (! $voter) {
            return redirect()
                ->route('admin.voters.index')
                ->with('message', 'The selected voter could not be found.')
                ->with('message_type', 'error');
        }

        $votes = DB::table('votes as v')
            ->leftJoin('elections as e', 'e.election_id', '=', 'v.election_id')
            ->leftJoin('candidates as c', 'c.candidate_id', '=', 'v.candidate_id')
            ->leftJoin('positions as p', 'p.position_id', '=', 'c.position_id')
            ->where('v.voter_id', $voter->voter_id)
            ->select(
                'v.vote_id',
                'v.voter_id',
                'v.election_id',
                'v.candidate_id',
                'v.created_at',
                'e.election_name',
                'e.school_year',
                'p.position_id',
                'p.position_name',
                'c.candidate_name',
                'c.party_list'
            )
            ->orderBy('v.created_at')
            ->orderBy('v.vote_id')
            ->get();

        return view('admin.votersDetail', [
            'voter' => $voter,
            'votes' => $votes,
        ]);
    }

    /**
     * Import voters from an uploaded file (CSV / Excel / Word / PDF).
     */
    public function import(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $request->validate([
            'import_file' => 'required|file',
        ]);

        $file      = $request->file('import_file');
        $fileName  = $file->getClientOriginalName();
        $fileExt   = strtolower($file->getClientOriginalExtension());
        $fileTmp   = $file->getRealPath();

        $allowedExtensions = ['xls', 'xlsx', 'csv', 'doc', 'docx', 'pdf'];

        if (! in_array($fileExt, $allowedExtensions)) {
            return back()->with('message', 'Invalid file type. Please upload an Excel, Word, PDF, or CSV file.')
                         ->with('message_type', 'error');
        }

        // Save a copy for diagnostics
        $savePath = storage_path('app/imports/' . date('Ymd_His') . '_' . basename($fileName));
        $file->storeAs('imports', date('Ymd_His') . '_' . basename($fileName));

        if ($fileExt === 'csv') {
            $rows = $this->parsePlainText($fileTmp);
        } elseif ($fileExt === 'xlsx' || $fileExt === 'xls') {
            $rows = $this->parseVoterFile($fileTmp);
        } else {
            return back()->with('message', 'Import for .' . $fileExt . ' files requires additional libraries. Please export your file as CSV or .xlsx and upload again.')
                         ->with('message_type', 'error');
        }

        if (empty($rows)) {
            return back()->with('message', 'No rows could be read from the file. Please make sure it contains Department, Student ID, and Code columns. (A copy was saved to /imports for diagnosis.)')
                         ->with('message_type', 'error');
        }

        $imported = 0;
        $skipped  = 0;
        $failed   = 0;
        $rowNum   = 0;

        foreach ($rows as $data) {
            $rowNum++;

            if (count(array_filter($data)) === 0) {
                continue;
            }

            if ($rowNum === 1 && $this->isHeaderRow($data)) {
                continue;
            }

            $department = $data[0] ?? '';
            $studentId  = $data[1] ?? '';
            $code       = $data[2] ?? '';

            if (empty($studentId)) {
                $skipped++;
                continue;
            }

            if (empty($department)) {
                $department = 'BSIT';
            }

            $dup = Voter::where('student_id', $studentId)->exists();

            if ($dup) {
                $skipped++;
                continue;
            }

            try {
                Voter::create([
                    'department' => $department,
                    'student_id' => $studentId,
                    'code'       => $code,
                    'status'     => 'pending',
                    'created_at' => now(),
                ]);
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
            }
        }

        $message = 'Import complete: ' . $imported . ' voter(s) added, ' . $skipped . ' skipped (duplicate/incomplete), ' . $failed . ' failed. Status set to pending for all.';
        $type = $imported > 0 ? 'success' : 'error';

        return back()->with('message', $message)->with('message_type', $type);
    }

    /**
     * Delete all voters.
     */
    public function destroyAll()
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $deleted = 0;

        $userRows = DB::table('users')->where('role', 'voter')->get();
        foreach ($userRows as $ur) {
            DB::table('users')->where('user_id', $ur->user_id)->delete();
            $deleted++;
        }

        Voter::query()->delete();

        return back()->with('message', 'All voters have been deleted (' . $deleted . ' account(s) removed).')
                     ->with('message_type', 'success');
    }

    /**
     * Delete a single voter.
     */
    public function destroy(Request $request, $id)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

$voterId = (int) $id;

        $voter = Voter::where('voter_id', $voterId)->first();

        $studentId = trim((string) $request->input('student_id', ''));
        if ($studentId === '' && $voter) {
            $studentId = trim((string) $voter->student_id);
        }
        if ($studentId === '') {
            $studentId = trim((string) $request->query('student_id', ''));
        }

        Voter::where('voter_id', $voterId)->delete();

        if ($studentId !== '') {
            DB::table('users')->where('student_id', $studentId)
                ->where('role', 'voter')
                ->delete();
        }

        $search = trim((string) $request->query('search', ''));

        return redirect()->route('admin.voters.index', $search !== '' ? ['search' => $search] : [])
            ->with('message', 'Voter #' . $voterId . ' has been deleted.')
            ->with('message_type', 'success');
    }

    /**
     * Download an empty Excel template for voter imports.
     */
    public function sample()
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'voters_template_');
        $zip = new \ZipArchive();

        if ($tempFile === false || $zip->open($tempFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            if ($tempFile !== false && file_exists($tempFile)) {
                @unlink($tempFile);
            }

            abort(500, 'Unable to create the Excel template.');
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Voters" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1"><c r="A1" t="inlineStr"><is><t>Department</t></is></c><c r="B1" t="inlineStr"><is><t>Student Number</t></is></c><c r="C1" t="inlineStr"><is><t>Code</t></is></c></row></sheetData></worksheet>');
        $zip->close();

        return response()->download(
            $tempFile,
            'voters_import_template.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    /* =====================================================================
       PARSER HELPERS (ported from legacy voters.php)
       ===================================================================== */

    private function isHeaderRow(array $data): bool
    {
        $joined = strtolower(implode(' ', array_filter($data)));
        foreach (['department', 'student', 'id', 'code', 'election'] as $kw) {
            if (strpos($joined, $kw) !== false) {
                return true;
            }
        }
        return false;
    }

    private function parseVoterFile(string $filePath): array
    {
        $rows = $this->parseXlsx($filePath);
        if (! empty($rows)) {
            return $rows;
        }
        $rows = $this->parsePlainText($filePath);
        if (! empty($rows)) {
            return $rows;
        }
        return [];
    }

    private function parseXlsx(string $filePath): array
    {
        $rows = [];

        if (! class_exists('ZipArchive')) {
            return $rows;
        }

        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return $rows;
        }

        // Shared strings
        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false && trim($sharedXml) !== '') {
            $dom = new \DOMDocument();
            @$dom->loadXML($sharedXml);
            foreach ($dom->getElementsByTagNameNS('*', 'si') as $si) {
                if (! $si instanceof \DOMElement) {
                    continue;
                }

                $str = '';
                foreach ($si->getElementsByTagNameNS('*', 't') as $t) {
                    $str .= $t->textContent;
                }
                $shared[] = $str;
            }
        }

        // Find worksheets
        $sheetEntries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $lower = strtolower($name);
            if (strpos($lower, 'xl/worksheets/') !== false && substr($lower, -4) === '.xml') {
                $sheetEntries[] = $name;
            }
        }
        sort($sheetEntries);

        foreach ($sheetEntries as $sheetEntry) {
            $sheetXml = $zip->getFromName($sheetEntry);
            if ($sheetXml === false || trim($sheetXml) === '') {
                continue;
            }
            $sheetRows = $this->parseOoxmlSheet($sheetXml, $shared);
            if (! empty($sheetRows)) {
                $zip->close();
                return $sheetRows;
            }
        }

        $zip->close();
        return $rows;
    }

    private function parseOoxmlSheet(string $sheetXml, array $shared): array
    {
        $rows = [];
        if (trim($sheetXml) === '') {
            return $rows;
        }

        $dom = new \DOMDocument();
        $loaded = @$dom->loadXML($sheetXml);
        if ($loaded && $dom->documentElement !== null) {
            $rowNodes = $dom->getElementsByTagNameNS('*', 'row');
            if ($rowNodes->length === 0) {
                $rowNodes = $dom->getElementsByTagName('row');
            }

            foreach ($rowNodes as $rowNode) {
                if (! $rowNode instanceof \DOMElement) {
                    continue;
                }

                $rowArr = [];
                $pos = 0;
                $cellNodes = $rowNode->getElementsByTagNameNS('*', 'c');
                if ($cellNodes->length === 0) {
                    $cellNodes = $rowNode->getElementsByTagName('c');
                }
                foreach ($cellNodes as $cell) {
                    if (! $cell instanceof \DOMElement) {
                        continue;
                    }

                    $ref = $cell->getAttribute('r');
                    $col = preg_replace('/[0-9]/', '', $ref);
                    if ($col === '') {
                        $col = chr(65 + $pos);
                    }
                    $pos++;

                    $type = $cell->getAttribute('t');
                    $value = '';

                    $vNodes = $cell->getElementsByTagNameNS('*', 'v');
                    if ($vNodes->length === 0) {
                        $vNodes = $cell->getElementsByTagName('v');
                    }
                    if ($vNodes->length > 0) {
                        $raw = trim($vNodes->item(0)->textContent);
                        if ($type === 's' || $type === 'S') {
                            $idx = (int) $raw;
                            $value = isset($shared[$idx]) ? $shared[$idx] : '';
                        } else {
                            $value = $raw;
                        }
                    } else {
                        $tNodes = $cell->getElementsByTagNameNS('*', 't');
                        if ($tNodes->length === 0) {
                            $tNodes = $cell->getElementsByTagName('t');
                        }
                        if ($tNodes->length > 0) {
                            $value = trim($tNodes->item(0)->textContent);
                        }
                    }

                    $rowArr[$col] = $value;
                }

                $rows[] = [
                    $rowArr['A'] ?? '',
                    $rowArr['B'] ?? '',
                    $rowArr['C'] ?? '',
                ];
            }
        }

        return $rows;
    }

    private function parsePlainText(string $filePath): array
    {
        $rows = [];
        $handle = @fopen($filePath, 'r');
        if ($handle !== false) {
            while (($line = fgets($handle)) !== false) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $parts = str_getcsv($line, ',');
                if (count($parts) < 2) {
                    $parts = str_getcsv($line, "\t");
                }
                if (count($parts) < 2) {
                    $parts = str_getcsv($line, ';');
                }
                if (count($parts) < 2) {
                    $parts = preg_split('/\s+/', $line);
                }
                $rows[] = array_pad($parts, 3, '');
            }
            fclose($handle);
        }
        return $rows;
    }
}
