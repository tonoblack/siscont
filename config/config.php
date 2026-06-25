<?php
// ============================================================
// config/config.php
// ============================================================

define('BASE_URL',    '/siscont');
define('ASSETS_URL',  '/siscont/assets');
define('APP_NAME',    'Siscont');
define('APP_VERSION', '1.0.0');
define('TIMEZONE',    'America/Sao_Paulo');

date_default_timezone_set(TIMEZONE);

// Banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'u833984732_siscont');
define('DB_USER', 'u833984732_usersiscont');
define('DB_PASS', 'u7P@L/sQqeV');
define('DB_CHAR', 'utf8mb4');

// Sessão
define('SESSION_NAME',    'siscont_sess');
define('SESSION_TIMEOUT', 3600); // 1 hora

// PDF (pasta para salvar temporários se necessário)
define('PDF_DIR', __DIR__ . '/../pdf_temp/');
