<?php
namespace App\controllers;

use App\config\responseHTTP;
use App\models\backupModel;
use App\config\Security;

class backupController {

    public static function crearBackupManual() {
        try {
            error_log("🚀 INICIANDO BACKUP MANUAL...");
            
            // Generar nombre automático con fecha
            $nombreArchivo = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $rutaBase = self::obtenerRutaBackups();
            $rutaArchivo = $rutaBase . $nombreArchivo;

            error_log("📁 Ruta de backup: " . $rutaArchivo);

            // Preparar datos
            $datosBackup = [
                'NOMBRE_ARCHIVO' => $nombreArchivo,
                'TIPO_RESPALDO' => 'MANUAL',
                'RUTA_ARCHIVO' => $rutaArchivo,
                'DETALLE' => 'Backup manual ejecutado',
                'CREADO_POR' => 'SISTEMA',
                'ESTADO' => 'EJECUTADO'
            ];

            // Crear backup físico
            $resultadoBackup = self::ejecutarBackupFisico($datosBackup);
            
            if (!$resultadoBackup) {
                error_log("❌ Falló la creación del backup físico");
                return json_encode(responseHTTP::status500('Error al crear el backup físico'));
            }

            // Guardar en base de datos
            $idBackup = backupModel::crearRegistroBackup($datosBackup);
            
            if (!$idBackup) {
                if (file_exists($rutaArchivo)) {
                    unlink($rutaArchivo);
                }
                error_log("❌ Falló el registro en BD");
                return json_encode(responseHTTP::status500('Error al guardar el registro del backup'));
            }

            error_log("✅ BACKUP MANUAL COMPLETADO EXITOSAMENTE - ID: " . $idBackup);
            return json_encode(responseHTTP::status200('Backup creado exitosamente', [
                'id_backup' => $idBackup,
                'archivo' => $datosBackup['NOMBRE_ARCHIVO'],
                'ruta' => $datosBackup['RUTA_ARCHIVO']
            ]));

        } catch (\Throwable $e) {
            error_log("💥 ERROR CRÍTICO en crearBackupManual: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error interno: ' . $e->getMessage()));
        }
    }

    public static function programarBackupAutomatico() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                return json_encode(responseHTTP::status400('Datos JSON inválidos'));
            }

            // Validaciones simplificadas - solo días y hora
            $errores = [];
            if (empty($input['FRECUENCIA'])) {
                $errores[] = "La frecuencia es obligatoria";
            }
            if (empty($input['HORA_EJECUCION'])) {
                $errores[] = "La hora de ejecución es obligatoria";
            }

            if (!empty($errores)) {
                return json_encode(responseHTTP::status400(implode(', ', $errores)));
            }

            // Generar nombre automático
            $rutaBase = self::obtenerRutaBackups();
            $nombreArchivo = 'backup_auto_' . date('Ymd') . '.sql';
            $rutaArchivo = $rutaBase . $nombreArchivo;

            $datosBackup = [
                'NOMBRE_ARCHIVO' => $nombreArchivo,
                'RUTA_ARCHIVO' => $rutaArchivo,
                'FRECUENCIA' => Security::sanitizeInput($input['FRECUENCIA']),
                'HORA_EJECUCION' => Security::sanitizeInput($input['HORA_EJECUCION']),
                'DIAS_SEMANA' => Security::sanitizeInput($input['DIAS_SEMANA'] ?? null),
                'ACTIVO' => 1,
                'CREADO_POR' => 'SISTEMA'
            ];

            $idBackup = backupModel::programarBackupAutomatico($datosBackup);
            
            if (!$idBackup) {
                return json_encode(responseHTTP::status500('Error al programar el backup automático'));
            }

            return json_encode(responseHTTP::status200('Backup automático programado exitosamente', [
                'id_backup' => $idBackup
            ]));

        } catch (\Throwable $e) {
            error_log("Error en programarBackupAutomatico: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error interno: ' . $e->getMessage()));
        }
    }

    public static function obtenerBackups() {
        try {
            $backups = backupModel::obtenerBackups();
            
            return json_encode(responseHTTP::status200('Backups obtenidos exitosamente', [
                'backups' => $backups
            ]));

        } catch (\Throwable $e) {
            error_log("Error en obtenerBackups: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error al obtener backups: ' . $e->getMessage()));
        }
    }

    public static function obtenerUltimosBackups() {
        try {
            $backups = backupModel::obtenerUltimosBackups(10); // Últimos 10 backups
            
            return json_encode(responseHTTP::status200('Backups obtenidos exitosamente', [
                'backups' => $backups
            ]));

        } catch (\Throwable $e) {
            error_log("Error en obtenerUltimosBackups: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error al obtener backups: ' . $e->getMessage()));
        }
    }

    public static function eliminarBackupsAntiguos() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $dias = (int)($input['dias'] ?? 30);

            if ($dias <= 0) {
                return json_encode(responseHTTP::status400('El número de días debe ser mayor a 0'));
            }

            $resultado = backupModel::eliminarBackupsAntiguos($dias);
            
            if ($resultado === false) {
                return json_encode(responseHTTP::status500('Error al eliminar backups antiguos'));
            }

            return json_encode(responseHTTP::status200("Backups anteriores a $dias días eliminados exitosamente", [
                'eliminados' => $resultado
            ]));

        } catch (\Throwable $e) {
            error_log("Error en eliminarBackupsAntiguos: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error interno: ' . $e->getMessage()));
        }
    }

    public static function ejecutarBackupsPendientes() {
        try {
            $backupsPendientes = backupModel::obtenerBackupsPendientes();
            $ejecutados = 0;

            foreach ($backupsPendientes as $backup) {
                $resultado = self::ejecutarBackupFisico([
                    'NOMBRE_ARCHIVO' => $backup['NOMBRE_ARCHIVO'],
                    'RUTA_ARCHIVO' => $backup['RUTA_ARCHIVO']
                ]);

                if ($resultado) {
                    backupModel::marcarBackupComoEjecutado($backup['ID_BACKUP']);
                    $ejecutados++;
                }
            }

            return json_encode(responseHTTP::status200("Backups pendientes ejecutados: $ejecutados", [
                'ejecutados' => $ejecutados,
                'total' => count($backupsPendientes)
            ]));

        } catch (\Throwable $e) {
            error_log("Error en ejecutarBackupsPendientes: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error interno: ' . $e->getMessage()));
        }
    }

    public static function obtenerEstadisticas() {
        try {
            $estadisticas = backupModel::obtenerEstadisticasBackups();
            
            return json_encode(responseHTTP::status200('Estadísticas obtenidas exitosamente', [
                'data' => $estadisticas
            ]));

        } catch (\Throwable $e) {
            error_log("Error en obtenerEstadisticas: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error al obtener estadísticas: ' . $e->getMessage()));
        }
    }

    public static function restaurarBackup() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                return json_encode(responseHTTP::status400('Datos JSON inválidos'));
            }

            // Validar ID del backup
            if (empty($input['id_backup'])) {
                return json_encode(responseHTTP::status400('ID del backup es requerido'));
            }

            // Obtener información del backup
            $backup = backupModel::obtenerBackupPorId($input['id_backup']);
            
            if (!$backup) {
                return json_encode(responseHTTP::status404('Backup no encontrado'));
            }

            // Verificar que el backup esté ejecutado
            if ($backup['ESTADO'] !== 'EJECUTADO') {
                return json_encode(responseHTTP::status400('Solo se pueden restaurar backups ejecutados'));
            }

            // Restaurar el backup seleccionado
            $resultado = self::ejecutarRestauracion($backup);
            
            if ($resultado) {
                return json_encode(responseHTTP::status200('Base de datos restaurada exitosamente', [
                    'backup_restaurado' => $backup['NOMBRE_ARCHIVO'],
                    'fecha_backup' => $backup['FECHA_BACKUP']
                ]));
            } else {
                return json_encode(responseHTTP::status500('Error al restaurar la base de datos'));
            }

        } catch (\Throwable $e) {
            error_log("Error en restaurarBackup: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error interno: ' . $e->getMessage()));
        }
    }

    public static function descargarBackup() {
        try {
            $idBackup = $_GET['id'] ?? null;
            
            if (!$idBackup) {
                return json_encode(responseHTTP::status400('ID del backup es requerido'));
            }

            $backup = backupModel::obtenerBackupPorId($idBackup);
            
            if (!$backup) {
                return json_encode(responseHTTP::status404('Backup no encontrado'));
            }

            // Verificar que el archivo existe
            if (!file_exists($backup['RUTA_ARCHIVO'])) {
                return json_encode(responseHTTP::status404('Archivo de backup no encontrado en el servidor'));
            }

            // Descargar archivo
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($backup['RUTA_ARCHIVO']) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($backup['RUTA_ARCHIVO']));
            readfile($backup['RUTA_ARCHIVO']);
            exit;

        } catch (\Throwable $e) {
            error_log("Error en descargarBackup: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error al descargar backup: ' . $e->getMessage()));
        }
    }

    public static function obtenerBackupsProgramados() {
        try {
            $backupsProgramados = backupModel::obtenerBackupsProgramados();
            
            return json_encode(responseHTTP::status200('Backups programados obtenidos exitosamente', [
                'backups_programados' => $backupsProgramados
            ]));

        } catch (\Throwable $e) {
            error_log("Error en obtenerBackupsProgramados: " . $e->getMessage());
            return json_encode(responseHTTP::status500('Error al obtener backups programados: ' . $e->getMessage()));
        }
    }

    // ========== MÉTODOS PRIVADOS MEJORADOS ==========

private static function obtenerRutaBackups() {
    // RUTA CORREGIDA - usar rutas absolutas
    $rutaBase = dirname(__DIR__, 2) . '/backups/';
    
    error_log("📂 Obteniendo ruta de backups: " . $rutaBase);
    
    // Crear directorio si no existe
    if (!is_dir($rutaBase)) {
        error_log("📁 Creando directorio de backups...");
        if (!mkdir($rutaBase, 0755, true)) {
            throw new \Exception("No se pudo crear el directorio: $rutaBase");
        }
        error_log("✅ Directorio creado exitosamente");
    }
    
    return $rutaBase;
}

    private static function verificarConexionBD() {
        try {
            error_log("🔍 Verificando conexión a BD...");
            
            $config = self::obtenerConfiguracionDesdeEnv();
            
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8";
            $options = [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_TIMEOUT => 10,
            ];
            
            error_log("🔗 Conectando a: " . str_replace($config['password'], '***', $dsn));
            
            $pdo = new \PDO($dsn, $config['user'], $config['password'], $options);
            
            // Verificar que hay tablas
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(\PDO::FETCH_COLUMN);
            
            if (empty($tables)) {
                throw new \Exception("No se encontraron tablas en la base de datos");
            }
            
            error_log("✅ Conexión a BD verificada. Tablas encontradas: " . count($tables));
            return true;
            
        } catch (\Throwable $e) {
            error_log("❌ Error verificando conexión BD: " . $e->getMessage());
            throw new \Exception("No se puede conectar a la base de datos: " . $e->getMessage());
        }
    }

private static function ejecutarBackupFisico($datosBackup) {
    try {
        error_log("🔄 INICIANDO EJECUTAR BACKUP FISICO...");
        
        // OBTENER CONFIGURACIÓN
        $config = self::obtenerConfiguracionDesdeEnv();
        
        $dbHost = $config['host'];
        $dbUser = $config['user'];
        $dbPass = $config['password'];
        $dbName = $config['database'];
        $dbPort = $config['port'];

        error_log("🔧 Configuración DB - Host: $dbHost, DB: $dbName, User: $dbUser, Puerto: $dbPort");

        // Crear directorio si no existe
        $directorio = dirname($datosBackup['RUTA_ARCHIVO']);
        if (!is_dir($directorio)) {
            error_log("📁 Creando directorio: $directorio");
            if (!mkdir($directorio, 0755, true)) {
                throw new \Exception("No se pudo crear el directorio: $directorio");
            }
        }

        // ESTRATEGIA 1: Mysqldump con diferentes opciones
        $mysqldumpPath = self::encontrarMySQLDump();
        
        if (!empty($mysqldumpPath)) {
            error_log("✅ mysqldump encontrado en: $mysqldumpPath");
            
            // Probar diferentes combinaciones de parámetros
            $comandos = self::generarComandosMysqldump($mysqldumpPath, $dbHost, $dbUser, $dbPass, $dbPort, $dbName, $datosBackup['RUTA_ARCHIVO']);
            
            foreach ($comandos as $index => $command) {
                error_log("🔄 Probando comando #" . ($index + 1) . "...");
                error_log("🔧 Comando: " . str_replace($dbPass, '***', $command['command']));
                
                if (self::ejecutarComandoMysqldump($command['command'], $dbPass, $datosBackup['RUTA_ARCHIVO'])) {
                    error_log("✅ Backup exitoso con comando #" . ($index + 1));
                    return true;
                }
            }
        }

        // ESTRATEGIA 2: Método PDO alternativo
        error_log("🔄 Todos los comandos mysqldump fallaron, intentando método PDO...");
        return self::crearBackupPDO($datosBackup);

    } catch (\Throwable $e) {
        error_log("❌ Error crítico en ejecutarBackupFisico: " . $e->getMessage());
        return false;
    }
}
private static function generarComandosMysqldump($mysqldumpPath, $host, $user, $password, $port, $database, $rutaArchivo) {
    $comandos = [];
    
    // Comando 1: Con variable de entorno para contraseña (más seguro)
    $cmd1 = "\"$mysqldumpPath\" --host=$host --user=$user --port=$port $database > \"$rutaArchivo\" 2>&1";
    $comandos[] = ['command' => $cmd1, 'use_env' => true];
    
    // Comando 2: Sin puerto explícito (usa default)
    $cmd2 = "\"$mysqldumpPath\" --host=$host --user=$user $database > \"$rutaArchivo\" 2>&1";
    $comandos[] = ['command' => $cmd2, 'use_env' => true];
    
    // Comando 3: Con contraseña en línea (menos seguro pero más compatible)
    if (!empty($password)) {
        $cmd3 = "\"$mysqldumpPath\" --host=$host --user=$user --password=\"$password\" --port=$port $database > \"$rutaArchivo\" 2>&1";
        $comandos[] = ['command' => $cmd3, 'use_env' => false];
    }
    
    // Comando 4: Solo parámetros básicos
    $cmd4 = "\"$mysqldumpPath\" -u $user $database > \"$rutaArchivo\" 2>&1";
    $comandos[] = ['command' => $cmd4, 'use_env' => true];
    
    // Comando 5: Para servidores remotos (sin socket)
    $cmd5 = "\"$mysqldumpPath\" --host=$host --user=$user --port=$port --protocol=TCP $database > \"$rutaArchivo\" 2>&1";
    $comandos[] = ['command' => $cmd5, 'use_env' => true];
    
    return $comandos;
}

private static function ejecutarComandoMysqldump($command, $password, $rutaArchivo) {
    try {
        // Establecer variable de entorno si es necesario
        if (strpos($command, 'use_env') !== false || !strpos($command, '--password=')) {
            if (!empty($password)) {
                putenv("MYSQL_PWD=$password");
            }
        }
        
        exec($command, $output, $returnVar);
        
        // Limpiar variable de entorno
        if (!empty($password)) {
            putenv("MYSQL_PWD");
        }
        
        if ($returnVar === 0 && file_exists($rutaArchivo)) {
            $fileSize = filesize($rutaArchivo);
            if ($fileSize > 100) {
                error_log("✅ Comando exitoso. Tamaño archivo: " . $fileSize . " bytes");
                return true;
            } else {
                // Eliminar archivo vacío
                if (file_exists($rutaArchivo)) {
                    unlink($rutaArchivo);
                }
            }
        }
        
        return false;
        
    } catch (\Throwable $e) {
        // Limpiar variable de entorno en caso de error
        if (!empty($password)) {
            putenv("MYSQL_PWD");
        }
        return false;
    }
}

private static function obtenerConfiguracionDesdeEnv() {
    try {
        error_log("🔧 Cargando configuración desde .env...");
        
        $dotenvPath = dirname(__DIR__, 2) . '/.env';
        error_log("📄 Buscando .env en: $dotenvPath");
        
        if (!file_exists($dotenvPath)) {
            throw new \Exception("Archivo .env no encontrado en: $dotenvPath");
        }
        
        // Cargar manualmente las variables
        $envContent = file_get_contents($dotenvPath);
        $lines = explode("\n", $envContent);
        
        $envVars = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && strpos($line, '=') !== false && !str_starts_with($line, '#')) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // REMOVER COMILLAS si existen
                if (preg_match('/^["\'](.*)["\']$/', $value, $matches)) {
                    $value = $matches[1];
                }
                
                $envVars[$key] = $value;
            }
        }
        
        // Obtener configuración con valores por defecto flexibles
        $host = $envVars['IP'] ?? $envVars['DB_HOST'] ?? 'localhost';
        $port = $envVars['PORT'] ?? $envVars['DB_PORT'] ?? '3306';
        $database = $envVars['DB'] ?? $envVars['DB_NAME'] ?? $envVars['DB_DATABASE'] ?? '';
        $user = $envVars['USER'] ?? $envVars['DB_USER'] ?? $envVars['DB_USERNAME'] ?? '';
        $password = $envVars['PASSWORD'] ?? $envVars['DB_PASS'] ?? $envVars['DB_PASSWORD'] ?? '';
        
        error_log("📋 Configuración obtenida - Host: $host, Port: $port, DB: $database, User: $user");
        
        if (empty($database) || empty($user)) {
            throw new \Exception("Configuración de base de datos incompleta en .env");
        }
        
        return [
            'host' => $host,
            'port' => $port,
            'database' => $database,
            'user' => $user,
            'password' => $password
        ];
        
    } catch (\Throwable $e) {
        error_log("❌ Error cargando configuración .env: " . $e->getMessage());
        throw $e;
    }
}

private static function encontrarMySQLDump() {
    error_log("🔍 Buscando mysqldump...");
    
    $mysqldumpPath = '';
    
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        error_log("🖥️ Sistema: Windows");
        // Rutas comunes en Windows/XAMPP - AGREGAR MÁS RUTAS
        $possiblePaths = [
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\xampp\mysql\bin\mysqldump',
            'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
            'C:\Program Files\MySQL\MySQL Server 5.7\bin\mysqldump.exe',
            'mysqldump.exe',
            'mysqldump' // Sin extensión también
        ];
        
        foreach ($possiblePaths as $path) {
            error_log("🔍 Verificando: $path");
            if (file_exists($path)) {
                $mysqldumpPath = $path;
                error_log("✅ Encontrado en: $path");
                break;
            }
        }
        
        // Si no se encontró en rutas fijas, buscar en PATH
        if (empty($mysqldumpPath)) {
            error_log("🔍 Buscando en PATH...");
            exec('where mysqldump 2>&1', $output, $returnVar);
            if ($returnVar === 0 && !empty($output[0])) {
                $foundPath = trim($output[0]);
                if (file_exists($foundPath)) {
                    $mysqldumpPath = $foundPath;
                    error_log("✅ Encontrado en PATH: $mysqldumpPath");
                }
            }
        }
    } else {
        error_log("🐧 Sistema: Linux/Mac");
        // Linux/Mac
        $possiblePaths = [
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/opt/local/bin/mysqldump',
            'mysqldump'
        ];
        
        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $mysqldumpPath = $path;
                error_log("✅ Encontrado en: $path");
                break;
            }
        }
        
        // Verificar si existe con which
        if (empty($mysqldumpPath)) {
            exec('which mysqldump 2>&1', $output, $returnVar);
            if ($returnVar === 0 && !empty($output[0]) && file_exists($output[0])) {
                $mysqldumpPath = $output[0];
                error_log("✅ Encontrado con which: $mysqldumpPath");
            }
        }
    }
    
 if (empty($mysqldumpPath)) {
        error_log("❌ No se pudo encontrar mysqldump en ninguna ubicación");
    } else {
        // Verificar que sea ejecutable
        if (!is_executable($mysqldumpPath)) {
            error_log("⚠️ mysqldump encontrado pero no es ejecutable, intentando de todos modos: $mysqldumpPath");
            // No vaciar el path, intentar de todos modos
        }
    }
    
    return $mysqldumpPath;
}




private static function crearBackupPDO($datosBackup) {
    try {
        error_log("🔄 Iniciando backup PDO...");
        
        $config = self::obtenerConfiguracionDesdeEnv();
        
        // Intentar diferentes hosts para mayor compatibilidad
        $hosts = [$config['host'], 'localhost', '127.0.0.1'];
        $pdo = null;
        
        foreach ($hosts as $host) {
            try {
                $dsn = "mysql:host={$host};port={$config['port']};dbname={$config['database']};charset=utf8";
                $options = [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false,
                    \PDO::ATTR_TIMEOUT => 30,
                ];
                
                error_log("🔗 Intentando conexión PDO a: " . str_replace($config['password'], '***', $dsn));
                
                $pdo = new \PDO($dsn, $config['user'], $config['password'], $options);
                error_log("✅ Conexión PDO exitosa con host: $host");
                break;
                
            } catch (\PDOException $e) {
                error_log("❌ Conexión PDO falló con host $host: " . $e->getMessage());
                continue;
            }
        }
        
        if (!$pdo) {
            throw new \Exception("No se pudo conectar a la base de datos con ningún host");
        }
        
        // Generar contenido del backup
        $backupContent = "-- Backup del Sistema Rosquilleria\n";
        $backupContent .= "-- Generado: " . date('Y-m-d H:i:s') . "\n";
        $backupContent .= "-- Base de datos: {$config['database']}\n";
        $backupContent .= "-- Método: PDO (Alternativo)\n";
        $backupContent .= "-- Host: {$config['host']}:{$config['port']}\n\n";
        
        // Obtener todas las tablas
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            throw new \Exception("No se encontraron tablas en la base de datos");
        }
        
        error_log("📊 Procesando " . count($tables) . " tablas...");
        
        foreach ($tables as $table) {
            error_log("📋 Procesando tabla: " . $table);
            
            try {
                // Obtener estructura de la tabla
                $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
                $createTable = $stmt->fetch();
                
                if ($createTable && isset($createTable['Create Table'])) {
                    $backupContent .= "\n-- --------------------------------------------------------\n";
                    $backupContent .= "-- Estructura para tabla: $table\n";
                    $backupContent .= "-- --------------------------------------------------------\n\n";
                    $backupContent .= "DROP TABLE IF EXISTS `$table`;\n";
                    $backupContent .= $createTable['Create Table'] . ";\n\n";
                    
                    // Obtener datos de la tabla (con límite para evitar timeout)
                    $backupContent .= "-- \n";
                    $backupContent .= "-- Volcado de datos para la tabla: $table\n";
                    $backupContent .= "-- \n\n";
                    
                    $stmtData = $pdo->query("SELECT * FROM `$table` LIMIT 1000");
                    $rows = $stmtData->fetchAll();
                    
                    if (!empty($rows)) {
                        $rowCount = 0;
                        
                        foreach ($rows as $row) {
                            $columns = [];
                            $values = [];
                            
                            foreach ($row as $column => $value) {
                                $columns[] = "`$column`";
                                if ($value === null) {
                                    $values[] = 'NULL';
                                } else {
                                    // Escapar caracteres especiales
                                    $escapedValue = str_replace("'", "''", $value);
                                    $escapedValue = str_replace("\\", "\\\\", $escapedValue);
                                    $escapedValue = str_replace("\n", "\\n", $escapedValue);
                                    $escapedValue = str_replace("\r", "\\r", $escapedValue);
                                    $values[] = "'" . $escapedValue . "'";
                                }
                            }
                            
                            $backupContent .= "INSERT INTO `$table` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                            $rowCount++;
                        }
                        
                        $backupContent .= "-- Total registros: $rowCount\n\n";
                        error_log("✅ Tabla $table: $rowCount registros exportados");
                    } else {
                        $backupContent .= "-- Tabla vacía\n\n";
                        error_log("ℹ️ Tabla $table: vacía");
                    }
                }
            } catch (\PDOException $e) {
                error_log("⚠️ Error procesando tabla $table: " . $e->getMessage());
                $backupContent .= "-- Error al procesar tabla $table: " . $e->getMessage() . "\n\n";
                continue; // Continuar con la siguiente tabla
            }
        }
        
        // Agregar información final
        $backupContent .= "-- \n";
        $backupContent .= "-- Fin del backup\n";
        $backupContent .= "-- Tablas exportadas: " . count($tables) . "\n";
        $backupContent .= "-- \n";
        
        // Guardar el archivo
        error_log("💾 Guardando archivo: " . $datosBackup['RUTA_ARCHIVO']);
        $bytesWritten = file_put_contents($datosBackup['RUTA_ARCHIVO'], $backupContent);
        
        if ($bytesWritten === false) {
            throw new \Exception("No se pudo escribir el archivo de backup PDO");
        }
        
        $fileSize = filesize($datosBackup['RUTA_ARCHIVO']);
        
        if ($fileSize > 1000) {
            error_log("✅ Backup PDO exitoso. Tamaño: " . $fileSize . " bytes");
            error_log("✅ Tablas exportadas: " . count($tables));
            return true;
        } else {
            if (file_exists($datosBackup['RUTA_ARCHIVO'])) {
                unlink($datosBackup['RUTA_ARCHIVO']);
            }
            throw new \Exception("El archivo de backup PDO está vacío o es muy pequeño (" . $fileSize . " bytes)");
        }
        
    } catch (\PDOException $e) {
        error_log("❌ Error PDO en crearBackupPDO: " . $e->getMessage());
        throw new \Exception("Error de base de datos: " . $e->getMessage());
    } catch (\Throwable $e) {
        error_log("❌ Error general en crearBackupPDO: " . $e->getMessage());
        throw $e;
    }
}



    private static function ejecutarRestauracion($backup) {
        try {
            // OBTENER CONFIGURACIÓN DESDE .env (igual que los otros métodos)
            $config = self::obtenerConfiguracionDesdeEnv();
            
            $dbHost = $config['host'];
            $dbUser = $config['user'];
            $dbPass = $config['password'];
            $dbName = $config['database'];
            $dbPort = $config['port'];

            error_log("🔧 Restauración - Configuración DB - Host: $dbHost, DB: $dbName, User: $dbUser");

            // Verificar que el archivo existe
            if (!file_exists($backup['RUTA_ARCHIVO'])) {
                throw new \Exception("Archivo de backup no encontrado: " . $backup['RUTA_ARCHIVO']);
            }

            // Verificar que el archivo no esté vacío
            $fileSize = filesize($backup['RUTA_ARCHIVO']);
            if ($fileSize < 100) {
                throw new \Exception("El archivo de backup está vacío o es muy pequeño: " . $fileSize . " bytes");
            }

            // Encontrar mysql (similar a encontrar mysqldump)
            $mysqlPath = self::encontrarMySQL();
            
            if (empty($mysqlPath)) {
                throw new \Exception("No se pudo encontrar mysql en el sistema");
            }

            // Comando mysql para restaurar (más robusto)
            $passwordPart = $dbPass ? "-p\"$dbPass\"" : "";
            $comando = "\"$mysqlPath\" -h $dbHost -P $dbPort -u $dbUser $passwordPart $dbName < \"{$backup['RUTA_ARCHIVO']}\" 2>&1";
            
            error_log("🔧 Ejecutando restauración: " . str_replace($dbPass, '***', $comando));
            
            exec($comando, $output, $returnVar);

            error_log("📄 Salida restauración: " . implode(', ', $output));
            error_log("📊 Código de retorno: " . $returnVar);

            if ($returnVar === 0) {
                error_log("✅ Restauración completada exitosamente");
                return true;
            } else {
                $errorMsg = "Error en restauración (código: $returnVar): " . implode(', ', $output);
                throw new \Exception($errorMsg);
            }

        } catch (\Throwable $e) {
            error_log("❌ Error en ejecutarRestauracion: " . $e->getMessage());
            return false;
        }
    }

    private static function encontrarMySQL() {
        $mysqlPath = '';
        
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Rutas comunes en Windows/XAMPP
            $possiblePaths = [
                'C:\xampp\mysql\bin\mysql.exe',
                'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe',
                'C:\Program Files\MySQL\MySQL Server 5.7\bin\mysql.exe',
                'mysql.exe'
            ];
            
            foreach ($possiblePaths as $path) {
                if (file_exists($path)) {
                    $mysqlPath = $path;
                    break;
                }
            }
            
            // Si no se encontró en rutas fijas, buscar en PATH
            if (empty($mysqlPath)) {
                exec('where mysql.exe 2>&1', $output, $returnVar);
                if ($returnVar === 0 && !empty($output[0])) {
                    $mysqlPath = $output[0];
                }
            }
        } else {
            // Linux/Mac
            $mysqlPath = 'mysql';
            
            // Verificar si existe
            exec('which mysql 2>&1', $output, $returnVar);
            if ($returnVar !== 0) {
                $mysqlPath = '';
            }
        }
        
        return $mysqlPath;
    }
}
?>