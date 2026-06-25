<?php
defined('APP_NAME') or die('Acesso negado.');

class EmpresaController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(): void {
        apenasAdmin();
        $empresa = $this->getEmpresa();
        $flash   = getFlash();
        require __DIR__ . '/../views/empresa/index.php';
    }

    public function update(): void {
        apenasAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('empresa'); }
        csrf_verify();

        $campos = ['nome','whatsapp','telefone','email','endereco','cidade','cnpj','logo_url'];
        $sets   = [];
        $params = [];
        foreach ($campos as $campo) {
            $sets[]          = "$campo = :$campo";
            $params[":$campo"] = trim($_POST[$campo] ?? '');
        }

        $stmt = $this->db->prepare("UPDATE empresa SET " . implode(',', $sets) . " WHERE id=1");
        $stmt->execute($params);

        flash('Dados da empresa atualizados!');
        redirect('empresa');
    }

    public static function getEmpresa(): array {
        $db   = Database::getInstance();
        $stmt = $db->query("SELECT * FROM empresa LIMIT 1");
        $emp  = $stmt->fetch();
        return $emp ?: ['nome'=>'','whatsapp'=>'','telefone'=>'','email'=>'','endereco'=>'','cidade'=>'','cnpj'=>'','logo_url'=>''];
    }
}
