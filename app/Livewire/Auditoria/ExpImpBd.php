<?php

namespace App\Livewire\Auditoria;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpImpBd extends Component
{
    use WithFileUploads;

    public $importFile;
    public $importFormat = 'sql';
    public $message = '';
    public $messageType = '';

    // 🔹 MODIFICADO: Se eliminan rutas fijas de Windows.
    // Se usarán los comandos estándar de PostgreSQL que están en el PATH.
    private $pgDumpPath = 'pg_dump';   // Comando para exportar
    private $psqlPath   = 'psql';      // Comando para importar

    /**
     * 🔹 NUEVO: Escucha eventos de Livewire para resetear mensajes.
     */
    protected $listeners = ['resetMessages'];

    /**
     * Exporta la base de datos PostgreSQL a un archivo .sql usando pg_dump.
     */
    public function exportDatabase($format = 'sql')
    {
        $this->resetMessages();

        try {
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $timestamp = now()->format('Y-m-d_His');
            $dbName = config('database.connections.pgsql.database');

            if (empty($dbName)) {
                throw new \Exception('El nombre de la base de datos no está definido en la configuración.');
            }

            // ==========================================
            //  LÓGICA PARA EXPORTAR EN FORMATO JSON
            // ==========================================
            if ($format === 'json') {
                $filename = "backup_{$dbName}_{$timestamp}.json";
                $filepath = "{$backupDir}/{$filename}";

                $tables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE'");
                $backupData = [];

                foreach ($tables as $table) {
                    $tableName = $table->table_name;
                    $backupData[$tableName] = DB::table($tableName)->get();
                }

                file_put_contents($filepath, json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                $this->dispatch('show-toast', [
                    'message' => 'Exportación de la base de datos a JSON completada.',
                    'type'    => 'success'
                ]);

                return response()->download($filepath)->deleteFileAfterSend(true);
            } 
            
            // ==========================================
            //  LÓGICA PARA EXPORTAR EN FORMATO SQL
            // ==========================================
            else {
                $pgDumpPath = $this->resolveBinaryPath('pg_dump');

                $filename = "backup_{$dbName}_{$timestamp}.sql";
                $filepath = "{$backupDir}/{$filename}";

                $dbHost = config('database.connections.pgsql.host', '127.0.0.1');
                $dbPort = config('database.connections.pgsql.port', '5432');
                $dbUser = config('database.connections.pgsql.username', 'postgres');
                $dbPassword = config('database.connections.pgsql.password');

                $command = sprintf(
                    '%s --clean --if-exists -h %s -p %s -U %s -d %s -f %s',
                    escapeshellarg($pgDumpPath),
                    escapeshellarg($dbHost),
                    escapeshellarg($dbPort),
                    escapeshellarg($dbUser),
                    escapeshellarg($dbName),
                    escapeshellarg($filepath)
                );

                putenv("PGPASSWORD={$dbPassword}");
                $process = Process::fromShellCommandline($command);
                $process->setTimeout(300); // 5 minutos
                $process->mustRun();       

                if (!file_exists($filepath)) {
                    throw new \Exception('No se pudo generar el archivo de backup SQL.');
                }

                $this->dispatch('show-toast', [
                    'message' => 'Exportación de la base de datos a SQL completada.',
                    'type'    => 'success'
                ]);

                return response()->download($filepath)->deleteFileAfterSend(true);
            }

        } catch (\Exception $e) {
            $this->message = 'Error al exportar: ' . $e->getMessage();
            $this->messageType = 'error';
            Log::error("Export Error ({$format}): " . $e->getMessage());
        }
    }

    /**
     * Importa un archivo .sql en la base de datos PostgreSQL usando psql.
     */
    public function importDatabase()
    {
        $this->resetMessages();

        // 1. Validar el archivo subido dinámicamente según el formato seleccionado
        $this->validate([
            'importFile' => 'required|file|mimes:' . $this->importFormat . '|max:102400',
        ], [
            'importFile.mimes' => "Solo se permiten archivos con extensión .{$this->importFormat}.",
        ]);

        $path = null;
        $userId = auth()->id();

        try {
            // 2. Guardar el archivo temporalmente y obtener la ruta real absoluta
            $path = $this->importFile->store('temp-imports');
            $fullPath = Storage::path($path);

            // 3. ENRUTAMIENTO ESTRICTO: Decidimos qué motor usar según el formato elegido
            if ($this->importFormat === 'sql') {
                
                // Si es SQL, usamos el comando nativo psql
                $this->executeSqlImport($fullPath);
                
            } elseif ($this->importFormat === 'json') {
                
                // Si es JSON, usamos nuestro método avanzado de Ordenamiento Topológico en PHP
                $this->executeJsonImport($fullPath);
                
            }

            // 4. Restaurar la sesión del usuario (vital si se vació y restauró la tabla de sesiones)
            if ($userId) {
                auth()->loginUsingId($userId);
            }

            // 5. Limpiar archivo temporal por seguridad
            Storage::delete($path);

            // 6. Mensaje de éxito
            $this->dispatch('show-toast', [
                'message' => "Importación de la base de datos ({$this->importFormat}) completada exitosamente.",
                'type'    => 'success'
            ]);

            $this->message = 'Importación completada exitosamente';
            $this->messageType = 'success';
            $this->reset(['importFile']);

        } catch (\Exception $e) {
            // Limpiar residuos en caso de fallo
            if ($path && Storage::exists($path)) {
                Storage::delete($path);
            }
            $this->message = 'Error al importar: ' . $e->getMessage();
            $this->messageType = 'error';
            \Illuminate\Support\Facades\Log::error('Import Error: ' . $e->getMessage());
        }
    }

    /**
     * 🔹 NUEVO: Ejecuta el comando psql para importar el archivo SQL.
     *
     * @param string $filepath Ruta completa del archivo .sql
     * @throws \Exception
     */
    private function executeSqlImport($filepath)
    {
        $dbName = config('database.connections.pgsql.database');
        $dbUser = config('database.connections.pgsql.username', 'postgres');
        $dbPassword = config('database.connections.pgsql.password');
        $dbHost = config('database.connections.pgsql.host', '127.0.0.1');
        $dbPort = config('database.connections.pgsql.port', '5432');

        if (empty($dbName)) {
            throw new \Exception('El nombre de la base de datos no puede estar vacío en la configuración.');
        }

        $psqlPath = $this->resolveBinaryPath('psql');

        // Construir comando: psql -v ON_ERROR_STOP=1 -h host -p puerto -U usuario -d basedatos < archivo.sql
        $command = sprintf(
            '%s -v ON_ERROR_STOP=1 -h %s -p %s -U %s -d %s < %s',
            escapeshellarg($psqlPath),
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbName),
            escapeshellarg($filepath)
        );

        putenv("PGPASSWORD={$dbPassword}");
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(600); // 10 minutos para importaciones grandes
        $process->mustRun();
    }

    /**
     * Ejecuta la importación de un archivo JSON usando Ordenamiento Topológico
     *
     * @param string $filepath Ruta completa del archivo .json
     * @throws \Exception
     */
    private function executeJsonImport($filepath)
    {
        $jsonContent = file_get_contents($filepath);
        $data = json_decode($jsonContent, true);

        if (!is_array($data)) {
            throw new \Exception('El archivo JSON está corrupto o no tiene un formato válido.');
        }

        // 1. Obtener el mapa de dependencias de las llaves foráneas desde PostgreSQL
        $fks = DB::select("
            SELECT
                tc.table_name AS child_table,
                ccu.table_name AS parent_table
            FROM
                information_schema.table_constraints AS tc
                JOIN information_schema.constraint_column_usage AS ccu
                  ON ccu.constraint_name = tc.constraint_name
            WHERE tc.constraint_type = 'FOREIGN KEY' 
              AND tc.table_schema = 'public'
        ");

        $dependencies = [];
        foreach ($fks as $fk) {
            $dependencies[$fk->child_table][] = $fk->parent_table;
        }

        // 2. Ordenamiento Topológico (Algoritmo para ordenar: Padres primero, Hijos después)
        $orderedTables = [];
        $visited = [];
        $visiting = [];

        $visit = function($table) use (&$visit, &$dependencies, &$orderedTables, &$visited, &$visiting) {
            if (isset($visited[$table])) return;
            if (isset($visiting[$table])) return; // Evitar ciclos infinitos
            
            $visiting[$table] = true;

            // Si esta tabla depende de otra (es hija), visitamos al padre primero
            if (isset($dependencies[$table])) {
                foreach ($dependencies[$table] as $dep) {
                    $visit($dep);
                }
            }

            unset($visiting[$table]);
            $visited[$table] = true;
            // Añadimos la tabla a la lista (Los padres quedan arriba, los hijos abajo)
            $orderedTables[] = $table;
        };

        // Procesamos todas las tablas que vienen en el archivo JSON
        foreach (array_keys($data) as $table) {
            $visit($table);
        }

        // 3. Ejecutar la transacción respetando la jerarquía relacional calculada
        DB::transaction(function () use ($data, $orderedTables) {
            
            // PASADA 1: VACIAR TABLAS (Orden Inverso: De Hijos a Padres)
            foreach (array_reverse($orderedTables) as $tableName) {
                if (isset($data[$tableName]) && \Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                    DB::table($tableName)->delete();
                }
            }

            // PASADA 2: INSERTAR DATOS (Orden Normal: De Padres a Hijos)
            foreach ($orderedTables as $tableName) {
                if (isset($data[$tableName]) && !empty($data[$tableName]) && \Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                    $chunks = array_chunk($data[$tableName], 500);
                    foreach ($chunks as $chunk) {
                        DB::table($tableName)->insert($chunk);
                    }
                }
            }

            // PASADA 3: RESTAURAR SECUENCIAS AUTO-INCREMENTABLES (Seguro contra 25P02)
            foreach ($orderedTables as $tableName) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tableName) && \Illuminate\Support\Facades\Schema::hasColumn($tableName, 'id')) {
                    
                    // Consultamos de forma segura y libre de errores si existe una secuencia para esta tabla
                    $secuencia = DB::selectOne("SELECT pg_get_serial_sequence(?, 'id') AS seq", [$tableName]);
                    
                    // Si la secuencia existe, la actualizamos sin riesgo de envenenar la transacción
                    if (!empty($secuencia->seq)) {
                        $seqName = $secuencia->seq;
                        DB::statement("SELECT setval('{$seqName}', COALESCE((SELECT MAX(id) FROM \"{$tableName}\"), 1))");
                    }
                }
            }
        });
    }

    /**
     * Resuelve y verifica la ruta del binario (pg_dump o psql).
     * Soporta .env (PG_DUMP_PATH / PSQL_PATH), PATH del sistema, y autodetección en Windows.
     *
     * @param string $commandName
     * @return string
     * @throws \Exception
     */
    private function resolveBinaryPath(string $commandName): string
    {
        $envKey = strtoupper($commandName) . '_PATH';
        if ($envPath = env($envKey)) {
            if (file_exists($envPath)) {
                return $envPath;
            }
        }

        // 1. Probar en PATH del sistema usando where (Windows) o which (Unix)
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $searchCmd = $isWindows ? "where {$commandName}" : "which {$commandName}";

        $check = Process::fromShellCommandline($searchCmd);
        $check->run();

        if ($check->isSuccessful()) {
            $outputLines = explode("\n", trim($check->getOutput()));
            if (!empty($outputLines[0])) {
                return trim($outputLines[0]);
            }
        }

        // 2. Autodetección de rutas estándar de PostgreSQL en Windows si no está en PATH
        if ($isWindows) {
            $commonPaths = glob("C:\\Program Files\\PostgreSQL\\*\\bin\\{$commandName}.exe");
            if (!empty($commonPaths)) {
                rsort($commonPaths);
                if (file_exists($commonPaths[0])) {
                    return $commonPaths[0];
                }
            }

            $commonPathsX86 = glob("C:\\Program Files (x86)\\PostgreSQL\\*\\bin\\{$commandName}.exe");
            if (!empty($commonPathsX86)) {
                rsort($commonPathsX86);
                if (file_exists($commonPathsX86[0])) {
                    return $commonPathsX86[0];
                }
            }
        }

        throw new \Exception("Comando '{$commandName}' no encontrado. Si estás en Windows, asegúrate de que la carpeta bin/ de PostgreSQL esté en las Variables de Entorno (PATH) o define {$envKey} en tu archivo .env.");
    }

    /**
     * Reinicia los mensajes de error/éxito.
     */
    public function resetMessages()
    {
        $this->message = '';
        $this->messageType = '';
    }

    /**
     * Renderiza la vista del componente.
     */
    public function render()
    {
        return view('livewire.auditoria.exp-imp-bd')->layout('layouts.app');
    }
}