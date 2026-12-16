docker compose exec -T php php -r '
require "vendor/autoload.php";
(new Symfony\Component\Dotenv\Dotenv())->bootEnv(".env");
$kernel = new App\Kernel($_SERVER["APP_ENV"], (bool) $_SERVER["APP_DEBUG"]);
$kernel->boot();
$conn = $kernel->getContainer()->get("doctrine.dbal.default_connection");
$conn->getNativeConnection()->exec(file_get_contents("php://stdin"));
echo "Import zakonczony pomyslnie.\n";
' < import_danych.sql
