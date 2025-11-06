<?php
/**
 * Configurazione Include e Dipendenze
 * Pinche Supplies - Sistema E-commerce
 * Aggiornato: 03 Nov 2025 - 21:54
 * 
 * Questo file gestisce tutti gli include e le dipendenze
 * del sistema Pinche Supplies per evitare conflitti.
 */

// Impedisci accesso diretto
if (!defined('PINCHE_SYSTEM')) {
    define('PINCHE_SYSTEM', true);
}

// =============================================
// CONFIGURAZIONE PATH BASE
// =============================================

// Directory principale del progetto
define('BASE_PATH', dirname(__DIR__));

// Percorsi delle directory principali
define('ROOT_PATH', BASE_PATH . '/');
define('ADMIN_PATH', BASE_PATH . '/admin/');
define('INCLUDES_PATH', BASE_PATH . '/includes/');
define('CLASSES_PATH', BASE_PATH . '/classes/');
define('CONFIG_PATH', BASE_PATH . '/config/');
define('ASSETS_PATH', BASE_PATH . '/assets/');
define('UPLOADS_PATH', BASE_PATH . '/uploads/');
define('LOGS_PATH', BASE_PATH . '/logs/');
define('BACKUP_PATH', BASE_PATH . '/backup/');

// =============================================
// CONFIGURAZIONE AUTOLOAD CLASSI
// =============================================

/**
 * Autoloader per le classi del sistema
 */
spl_autoload_register(function ($className) {
    // Mappatura classi e loro percorsi
    $classMap = [
        'Database' => CLASSES_PATH . 'Database.php',
        'Product' => CLASSES_PATH . 'Product.php',
        'Category' => CLASSES_PATH . 'Category.php',
        'Customer' => CLASSES_PATH . 'Customer.php',
        'Order' => CLASSES_PATH . 'Order.php',
        'Cart' => CLASSES_PATH . 'Cart.php',
        'ProductManager' => ADMIN_PATH . 'products-manager.php',
    ];
    
    // Verifica se la classe è nel mapping
    if (isset($classMap[$className])) {
        $classFile = $classMap[$className];
        if (file_exists($classFile)) {
            require_once $classFile;
            return true;
        }
    }
    
    // Tentativo di auto-discovery per classi Admin
    if (strpos($className, 'Admin') !== false) {
        $classFile = ADMIN_PATH . 'classes/' . $className . '.php';
        if (file_exists($classFile)) {
            require_once $classFile;
            return true;
        }
    }
    
    return false;
});

// =============================================
// CONFIGURAZIONE INCLUDE STANDARD
// =============================================

/**
 * Includi tutti i file di configurazione necessari
 */
function includeConfigFiles() {
    $configFiles = [
        CONFIG_PATH . 'config.php',              // Configurazione principale
        CONFIG_PATH . 'database-config.php',     // Configurazione database completa
    ];
    
    foreach ($configFiles as $file) {
        if (file_exists($file)) {
            require_once $file;
        } else {
            error_log("File di configurazione non trovato: $file");
        }
    }
}

/**
 * Includi tutti i file di funzioni
 */
function includeFunctionFiles() {
    $functionFiles = [
        INCLUDES_PATH . 'functions.php',                 // Funzioni generali
        (defined('IS_ADMIN') ? ADMIN_PATH . 'includes/functions.php' : null), // Funzioni admin se necessario
    ];
    
    foreach ($functionFiles as $file) {
        if ($file && file_exists($file)) {
            require_once $file;
        }
    }
}

/**
 * Verifica e crea directory necessarie
 */
function createNecessaryDirectories() {
    $directories = [
        UPLOADS_PATH,
        UPLOADS_PATH . 'products/',
        UPLOADS_PATH . 'categories/',
        UPLOADS_PATH . 'customers/',
        LOGS_PATH,
        BACKUP_PATH,
        BASE_PATH . '/temp/',
    ];
    
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

// =============================================
// CONFIGURAZIONE ERRORI E LOG
// =============================================

/**
 * Configura gestione errori
 */
function configureErrorHandling() {
    // Imposta livello di reporting errori
    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
    } else {
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
    }
    
    // File di log errori
    $logFile = defined('LOG_FILE') ? LOG_FILE : LOGS_PATH . 'errors.log';
    ini_set('error_log', $logFile);
}

/**
 * Configura gestione eccezioni
 */
function configureExceptionHandling() {
    set_exception_handler(function ($exception) {
        $message = "Uncaught exception: " . $exception->getMessage();
        error_log($message);
        
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            echo "<h1>Errore Sistema</h1>";
            echo "<p>" . htmlspecialchars($message) . "</p>";
            echo "<pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
        } else {
            echo "<h1>Sistema Temporaneamente Non Disponibile</h1>";
            echo "<p>Ci scusiamo per l'inconveniente. Riprova tra qualche minuto.</p>";
        }
        
        exit(1);
    });
}

// =============================================
// FUNZIONI UTILITY INCLUDE
// =============================================

/**
 * Ottieni percorso completo di un file
 */
function getFilePath($relativePath) {
    $filePath = ROOT_PATH . ltrim($relativePath, '/');
    return realpath($filePath) ?: $filePath;
}

/**
 * Verifica se un file esiste nel percorso corretto
 */
function fileExistsInPath($relativePath) {
    return file_exists(getFilePath($relativePath));
}

/**
 * Includi file solo se esiste (senza errori)
 */
function includeIfExists($relativePath) {
    $filePath = getFilePath($relativePath);
    if (file_exists($filePath)) {
        require_once $filePath;
        return true;
    }
    return false;
}

/**
 * Lista tutti i file in una directory
 */
function listFilesInDirectory($relativePath, $extension = null) {
    $dirPath = getFilePath($relativePath);
    
    if (!is_dir($dirPath)) {
        return [];
    }
    
    $files = [];
    $iterator = new DirectoryIterator($dirPath);
    
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            if ($extension === null || $file->getExtension() === $extension) {
                $files[] = $file->getFilename();
            }
        }
    }
    
    return $files;
}

/**
 * Verifica conflitti di include
 */
function checkIncludeConflicts() {
    $conflicts = [];
    
    // Controlla se ci sono più file functions.php
    $functionsFiles = [
        INCLUDES_PATH . 'functions.php',
        ADMIN_PATH . 'includes/functions.php'
    ];
    
    foreach ($functionsFiles as $file) {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            
            // Cerca funzioni duplicate
            preg_match_all('/function\s+(\w+)\s*\(/', $content, $matches);
            foreach ($matches[1] as $functionName) {
                $conflicts[] = "Funzione duplicata trovata: $functionName in " . basename($file);
            }
        }
    }
    
    return $conflicts;
}

/**
 * Risolvi conflitti di include
 */
function resolveIncludeConflicts() {
    $conflicts = checkIncludeConflicts();
    
    if (!empty($conflicts)) {
        foreach ($conflicts as $conflict) {
            error_log("Conflitto include: $conflict");
        }
        
        // In produzione, logga solo
        if (!defined('DEBUG_MODE') || !DEBUG_MODE) {
            return;
        }
        
        // In debug, mostra conflitti
        echo "<h3>Conflitti Include Rilevati:</h3><ul>";
        foreach ($conflicts as $conflict) {
            echo "<li>" . htmlspecialchars($conflict) . "</li>";
        }
        echo "</ul>";
    }
}

// =============================================
// CONFIGURAZIONE SESSIONI
// =============================================

/**
 * Configura sessioni sicure
 */
function configureSecureSessions() {
    if (session_status() === PHP_SESSION_NONE) {
        // Configurazioni di sicurezza
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
        
        // Nome della sessione
        session_name('PINCHE_SESSION');
        
        // Timeout sessione
        $timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 1800;
        ini_set('session.gc_maxlifetime', $timeout);
        
        session_start();
    }
}

// =============================================
// INIZIALIZZAZIONE SISTEMA
// =============================================

/**
 * Inizializza il sistema completo
 */
function initializeSystem() {
    // 1. Configura gestione errori
    configureErrorHandling();
    configureExceptionHandling();
    
    // 2. Crea directory necessarie
    createNecessaryDirectories();
    
    // 3. Includi configurazioni
    includeConfigFiles();
    
    // 4. Includi funzioni
    includeFunctionFiles();
    
    // 5. Configura sessioni
    configureSecureSessions();
    
    // 6. Risolvi conflitti
    resolveIncludeConflicts();
    
    // 7. Log inizializzazione
    if (function_exists('logActivity')) {
        logActivity('system_init', 'Sistema inizializzato correttamente');
    }
}

// Auto-inizializzazione se richiesto
if (defined('AUTO_INIT_SYSTEM') && AUTO_INIT_SYSTEM) {
    initializeSystem();
}

// =============================================
// INFORMAZIONI SISTEMA
// =============================================

/**
 * Ottieni informazioni sullo stato del sistema
 */
function getSystemInfo() {
    return [
        'version' => '1.0.0',
        'initialized' => defined('PINCHE_SYSTEM'),
        'php_version' => PHP_VERSION,
        'base_path' => BASE_PATH,
        'config_loaded' => defined('DB_HOST'),
        'database_connected' => function_exists('testDatabaseConnection') ? testDatabaseConnection() : false,
        'directories_created' => is_dir(UPLOADS_PATH) && is_dir(LOGS_PATH),
        'conflicts_detected' => checkIncludeConflicts(),
        'timezone' => date_default_timezone_get(),
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time')
    ];
}

/**
 * Verifica stato del sistema
 */
function validateSystemStatus() {
    $status = [
        'config_files' => [
            'config.php' => file_exists(CONFIG_PATH . 'config.php'),
            'database-config.php' => file_exists(CONFIG_PATH . 'database-config.php')
        ],
        'class_files' => [
            'Database.php' => file_exists(CLASSES_PATH . 'Database.php'),
            'Product.php' => file_exists(CLASSES_PATH . 'Product.php'),
            'Cart.php' => file_exists(CLASSES_PATH . 'Cart.php')
        ],
        'function_files' => [
            'functions.php' => file_exists(INCLUDES_PATH . 'functions.php'),
            'admin functions.php' => file_exists(ADMIN_PATH . 'includes/functions.php')
        ],
        'directories' => [
            'uploads' => is_dir(UPLOADS_PATH),
            'logs' => is_dir(LOGS_PATH),
            'backup' => is_dir(BACKUP_PATH),
            'assets' => is_dir(ASSETS_PATH)
        ]
    ];
    
    return $status;
}
?>
