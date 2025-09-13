<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    // Show backup form
    public function form()
    {
        // Get all table names in the database
        $tables = DB::select('SHOW TABLES');
        $tables = array_map('current', $tables);

        return view('backup.backup_form', compact('tables'));
    }

    // Generate backup
    public function generate(Request $request)
    {
        $request->validate([
            'backup_type' => 'required|in:full,custom',
            'tables' => 'nullable|array',
        ]);

        $tables = $request->backup_type === 'full' ? DB::select('SHOW TABLES') : $request->tables;
        $tables = $request->backup_type === 'full' ? array_map('current', $tables) : $tables;

        $filename = 'database-backup-' . date('Y-m-d_H-i-s') . '.csv';

        $response = new StreamedResponse(function () use ($tables) {
            $handle = fopen('php://output', 'w');

            foreach ($tables as $table) {
                $rows = DB::table($table)->get();

                if ($rows->count() > 0) {
                    // Write table name as header
                    fputcsv($handle, [$table]);
                    // Write column names
                    fputcsv($handle, array_keys((array)$rows->first()));

                    // Write data rows
                    foreach ($rows as $row) {
                        fputcsv($handle, (array)$row);
                    }

                    // Empty line between tables
                    fputcsv($handle, []);
                }
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }
    

}
