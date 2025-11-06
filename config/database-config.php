<?php
/**
 * Configurazione Completa della Base Dati
 * Pinche Supplies - Sistema E-commerce
 * Aggiornato: 03 Nov 2025 - 21:54
 * 
 * Questo file contiene tutte le configurazioni necessarie per la connessione
 * e gestione della base dati del sistema Pinche Supplies.
 */

// =============================================
// CONFIGURAZIONE BASE DATI PRINCIPALE
// =============================================

// Credenziali Base Dati
define('DB_HOST', 'localhost');
define('DB_NAME', 'a0030995_pinche');
define('DB_USER', 'a0030995_pinche');
define('DB_PASS', 'vawuDU97zu');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

// Opzioni Connessione PDO
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
    PDO::ATTR_PERSISTENT => false,
    PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
]);

// Timeout Connessione (in secondi)
define('DB_TIMEOUT', 30);

// =============================================
// CONFIGURAZIONE REPLICA/MASTER-SLAVE (Opzionale)
// =============================================

// Configurazione per future espansioni
define('DB_MASTER_HOST', 'localhost');
define('DB_SLAVE_HOST', 'localhost');
define('DB_USE_SLAVE', false);

// =============================================
// CONFIGURAZIONE BACKUP
// =============================================

// Parametri Backup Automatico
define('BACKUP_ENABLED', true);
define('BACKUP_PATH', '../backups/database/');
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly
define('BACKUP_RETENTION_DAYS', 30);
define('BACKUP_MAX_SIZE', 100 * 1024 * 1024); // 100MB

// Formato backup
define('BACKUP_FORMAT', 'sql'); // sql, json, xml

// =============================================
// CONFIGURAZIONE CACHE DATABASE
// =============================================

// Cache Query (Redis/Memcached opzionale)
define('DB_CACHE_ENABLED', true);
define('DB_CACHE_TTL', 3600); // 1 ora
define('DB_CACHE_PREFIX', 'pinche_db_');

// Cache per contatori e statistiche
define('STATS_CACHE_TTL', 1800); // 30 minuti

// =============================================
// CONFIGURAZIONE PERFORMANCE
// =============================================

// Limiti Query
define('DB_MAX_EXECUTION_TIME', 60); // secondi
define('DB_MAX_ROWS', 10000);

// Pagination
define('DEFAULT_PAGE_SIZE', 15);
define('MAX_PAGE_SIZE', 100);

// =============================================
// CONFIGURAZIONE SICUREZZA DATABASE
// =============================================

// Whitelist IP per accesso diretto DB (se necessario)
define('DB_ALLOWED_IPS', [
    '127.0.0.1',
    'localhost'
]);

// Crittografia dati sensibili
define('DB_ENCRYPTION_KEY', 'pinche_supplies_2025_encryption_key'); // Cambiare in produzione

// Audit Log
define('DB_AUDIT_ENABLED', true);
define('DB_AUDIT_LOG_PATH', '../logs/database-audit.log');

// =============================================
// CONFIGURAZIONE TABELLE SISTEMA
// =============================================

// Tabella principale prodotti
define('TABLE_PRODUCTS', 'products');
define('TABLE_CATEGORIES', 'categories');
define('TABLE_PRODUCT_IMAGES', 'product_images');
define('TABLE_PRODUCT_VARIANTS', 'product_variants');

// Tabella ordini e clienti
define('TABLE_ORDERS', 'orders');
define('TABLE_ORDER_ITEMS', 'order_items');
define('TABLE_CUSTOMERS', 'customers');
define('TABLE_CUSTOMER_ADDRESSES', 'customer_addresses');

// Tabelle di sistema
define('TABLE_SETTINGS', 'settings');
define('TABLE_SESSIONS', 'sessions');
define('TABLE_LOGS', 'system_logs');

// =============================================
// CONFIGURAZIONE INDICI E OTTIMIZZAZIONI
// =============================================

// Indici obbligatori per performance
define('REQUIRED_INDEXES', [
    'products' => [
        'idx_category_active' => '(category_id, is_active)',
        'idx_featured_active' => '(is_featured, is_active)',
        'idx_price_stock' => '(price, stock)',
        'idx_sku' => '(sku)',
        'idx_slug' => '(slug)'
    ],
    'orders' => [
        'idx_customer' => '(customer_id)',
        'idx_status' => '(order_status)',
        'idx_payment' => '(payment_status)',
        'idx_created' => '(created_at)'
    ],
    'customers' => [
        'idx_email' => '(email)',
        'idx_active' => '(is_active)',
        'idx_verified' => '(is_verified)'
    ]
]);

// =============================================
// CONFIGURAZIONE TRANSACTION E LOCK
// =============================================

// Gestione Lock per operazioni critiche
define('DB_LOCK_TIMEOUT', 10); // secondi
define('DB_DEADLOCK_RETRY', 3);
define('DB_DEADLOCK_RETRY_DELAY', 100); // millisecondi

// =============================================
// CONFIGURAZIONE MONITORAGGIO
// =============================================

// Monitoraggio performance query
define('DB_SLOW_QUERY_LOG', true);
define('DB_SLOW_QUERY_THRESHOLD', 2); // secondi
define('DB_SLOW_QUERY_LOG_PATH', '../logs/slow-queries.log');

// Statistiche connessioni
define('DB_MONITOR_CONNECTIONS', true);
define('DB_MAX_CONNECTIONS', 100);

// =============================================
// CONFIGURAZIONE EMERGENZA E RECOVERY
// =============================================

// Parametri recovery automatico
define('DB_AUTO_RECONNECT', true);
define('DB_RECONNECT_MAX_ATTEMPTS', 3);
define('DB_RECONNECT_DELAY', 1); // secondi

// Modalità manutenzione
define('DB_MAINTENANCE_MODE', false);
define('DB_MAINTENANCE_MESSAGE', 'Sistema in manutenzione. Riprova tra qualche minuto.');

// =============================================
// FUNZIONI UTILITY
// =============================================

/**
 * Ottieni stringa di connessione DSN
 * @return string
 */
function getDsn() {
    return "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
}

/**
 * Ottieni opzioni di connessione PDO
 * @return array
 */
function getConnectionOptions() {
    return DB_OPTIONS;
}

/**
 * Testa connessione alla base dati
 * @return bool
 */
function testDatabaseConnection() {
    try {
        $dsn = getDsn();
        $pdo = new PDO($dsn, DB_USER, DB_PASS, DB_OPTIONS);
        
        // Test query
        $stmt = $pdo->query("SELECT 1 as test");
        $result = $stmt->fetch();
        
        return $result['test'] == 1;
    } catch (Exception $e) {
        error_log("Database connection test failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Ottieni informazioni sulla base dati
 * @return array|null
 */
function getDatabaseInfo() {
    try {
        $db = Database::getInstance();
        return $db->getInfo();
    } catch (Exception $e) {
        error_log("Error getting database info: " . $e->getMessage());
        return null;
    }
}

/**
 * Verifica se una tabella esiste
 * @param string $tableName
 * @return bool
 */
function tableExists($tableName) {
    try {
        $db = Database::getInstance();
        $result = $db->fetchOne("SHOW TABLES LIKE ?", [$tableName]);
        return !empty($result);
    } catch (Exception $e) {
        error_log("Error checking table existence: " . $e->getMessage());
        return false;
    }
}

/**
 * Ottieni dimensioni delle tabelle
 * @return array
 */
function getTableSizes() {
    try {
        $db = Database::getInstance();
        $sql = "
            SELECT 
                table_name as 'table',
                ROUND(((data_length + index_length) / 1024 / 1024), 2) as 'size_mb',
                table_rows as 'rows'
            FROM information_schema.TABLES 
            WHERE table_schema = ?
            ORDER BY (data_length + index_length) DESC
        ";
        
        return $db->fetchAll($sql, [DB_NAME]);
    } catch (Exception $e) {
        error_log("Error getting table sizes: " . $e->getMessage());
        return [];
    }
}

/**
 * Ottieni statistiche del database
 * @return array
 */
function getDatabaseStats() {
    try {
        $stats = [];
        
        // Conta records per tabella principale
        $mainTables = [TABLE_PRODUCTS, TABLE_ORDERS, TABLE_CUSTOMERS, TABLE_CATEGORIES];
        
        foreach ($mainTables as $table) {
            if (tableExists($table)) {
                $db = Database::getInstance();
                $count = $db->count($table);
                $stats[$table] = $count;
            }
        }
        
        // Statistiche connessioni
        if (DB_MONITOR_CONNECTIONS) {
            try {
                $db = Database::getInstance();
                $connections = $db->fetchOne("SHOW STATUS LIKE 'Threads_connected'");
                $maxConnections = $db->fetchOne("SHOW VARIABLES LIKE 'max_connections'");
                
                $stats['connections'] = [
                    'current' => $connections['Value'] ?? 0,
                    'max' => $maxConnections['Value'] ?? 0,
                    'usage_percent' => round(($connections['Value'] / $maxConnections['Value']) * 100, 2)
                ];
            } catch (Exception $e) {
                $stats['connections'] = ['error' => $e->getMessage()];
            }
        }
        
        return $stats;
        
    } catch (Exception $e) {
        error_log("Error getting database stats: " . $e->getMessage());
        return [];
    }
}

/**
 * Verifica integrità delle tabelle
 * @return array
 */
function checkTableIntegrity() {
    $results = [];
    $mainTables = [TABLE_PRODUCTS, TABLE_ORDERS, TABLE_CUSTOMERS, TABLE_CATEGORIES];
    
    foreach ($mainTables as $table) {
        if (tableExists($table)) {
            try {
                $db = Database::getInstance();
                $result = $db->fetchOne("CHECK TABLE " . $table);
                $results[$table] = [
                    'status' => $result['Msg_text'],
                    'type' => $result['Msg_type'],
                    'ok' => $result['Msg_text'] === 'OK'
                ];
            } catch (Exception $e) {
                $results[$table] = [
                    'status' => 'Error: ' . $e->getMessage(),
                    'type' => 'error',
                    'ok' => false
                ];
            }
        } else {
            $results[$table] = [
                'status' => 'Table not found',
                'type' => 'error',
                'ok' => false
            ];
        }
    }
    
    return $results;
}

/**
 * Ottieni configurazione completa del database
 * @return array
 */
function getDatabaseConfig() {
    return [
        'connection' => [
            'host' => DB_HOST,
            'database' => DB_NAME,
            'username' => DB_USER,
            'password' => DB_PASS,
            'charset' => DB_CHARSET,
            'collation' => DB_COLLATION,
            'timeout' => DB_TIMEOUT,
            'options' => DB_OPTIONS
        ],
        'backup' => [
            'enabled' => BACKUP_ENABLED,
            'path' => BACKUP_PATH,
            'frequency' => BACKUP_FREQUENCY,
            'retention_days' => BACKUP_RETENTION_DAYS
        ],
        'cache' => [
            'enabled' => DB_CACHE_ENABLED,
            'ttl' => DB_CACHE_TTL,
            'prefix' => DB_CACHE_PREFIX
        ],
        'performance' => [
            'max_execution_time' => DB_MAX_EXECUTION_TIME,
            'max_rows' => DB_MAX_ROWS,
            'default_page_size' => DEFAULT_PAGE_SIZE
        ],
        'security' => [
            'audit_enabled' => DB_AUDIT_ENABLED,
            'encryption_key' => DB_ENCRYPTION_KEY,
            'allowed_ips' => DB_ALLOWED_IPS
        ],
        'monitoring' => [
            'slow_query_log' => DB_SLOW_QUERY_LOG,
            'slow_query_threshold' => DB_SLOW_QUERY_THRESHOLD,
            'monitor_connections' => DB_MONITOR_CONNECTIONS
        ]
    ];
}

// =============================================
// VALIDAZIONE CONFIGURAZIONE
// =============================================

/**
 * Valida la configurazione del database
 * @return array Array di errori (vuoto se tutto OK)
 */
function validateDatabaseConfig() {
    $errors = [];
    
    // Controlla costanti obbligatorie
    $required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
    
    foreach ($required as $const) {
        if (!defined($const) || empty(constant($const))) {
            $errors[] = "Costante mancante o vuota: $const";
        }
    }
    
    // Testa connessione
    if (!testDatabaseConnection()) {
        $errors[] = "Impossibile connettersi alla base dati";
    }
    
    // Verifica permessi
    try {
        $db = Database::getInstance();
        $db->execute("SELECT 1");
    } catch (Exception $e) {
        $errors[] = "Errore permessi database: " . $e->getMessage();
    }
    
    return $errors;
}

// =============================================
// AUTO-INITIALIZATION
// =============================================

// Se siamo in debug mode, valida la configurazione
if (defined('DEBUG_MODE') && DEBUG_MODE) {
    $configErrors = validateDatabaseConfig();
    if (!empty($configErrors)) {
        foreach ($configErrors as $error) {
            error_log("Database Config Error: $error");
        }
    }
}

// Crea cartelle necessarie se non esistono
if (!file_exists(BACKUP_PATH)) {
    @mkdir(BACKUP_PATH, 0755, true);
}

if (!file_exists(dirname(DB_SLOW_QUERY_LOG_PATH))) {
    @mkdir(dirname(DB_SLOW_QUERY_LOG_PATH), 0755, true);
}

if (!file_exists(dirname(DB_AUDIT_LOG_PATH))) {
    @mkdir(dirname(DB_AUDIT_LOG_PATH), 0755, true);
}
?>
