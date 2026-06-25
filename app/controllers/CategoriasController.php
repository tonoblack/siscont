<?php
defined('APP_NAME') or die('Acesso negado.');

class CategoriasController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(): void {
        apenasAdmin();
        $cats  = $this->db->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();
        $flash = getFlash();
        require __DIR__ . '/../views/categorias/index.php';
    }

    public function store(): void {
        apenasAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('categorias'); }
        csrf_verify();

        $nome = trim($_POST['nome'] ?? '');

        if (empty($nome)) {
            flash('Preencha o nome da categoria.', 'danger');
            redirect('categorias');
        }

        $stmt = $this->db->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
        $stmt->execute([':nome' => $nome]);
        flash('Categoria criada!');
        redirect('categorias');
    }

    public function update(): void {
        apenasAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('categorias'); }
        csrf_verify();

        $id    = (int)($_POST['id']   ?? 0);
        $nome  = trim($_POST['nome']  ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if (empty($nome)) {
            flash('Preencha o nome.', 'danger');
            redirect('categorias');
        }

        $stmt = $this->db->prepare("UPDATE categorias SET nome=:nome, ativo=:ativo WHERE id=:id");
        $stmt->execute([':nome' => $nome, ':ativo' => $ativo, ':id' => $id]);
        flash('Categoria atualizada!');
        redirect('categorias');
    }

    public function delete(): void {
        apenasAdmin();
        csrf_verify();
        $id = (int)($_GET['id'] ?? 0);

        $count = $this->db->prepare("SELECT COUNT(*) FROM movimentacoes WHERE categoria_id=?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            flash('Não é possível excluir: categoria possui movimentações vinculadas.', 'warning');
            redirect('categorias');
        }

        $this->db->prepare("DELETE FROM categorias WHERE id=?")->execute([$id]);
        flash('Categoria excluída.');
        redirect('categorias');
    }

    public function get(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id=? LIMIT 1");
        $stmt->execute([$id]);
        jsonResponse($stmt->fetch() ?: []);
    }
    // AJAX — criar categoria rápida pelo botão + do dashboard
    public function criarAjax(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro'=>'Método inválido'],405); }
        $nome = trim($_POST['nome'] ?? '');
        if (empty($nome)) { jsonResponse(['erro'=>'Nome é obrigatório'],422); }

        // Verifica se já existe
        $chk = $this->db->prepare("SELECT id, nome FROM categorias WHERE nome = :nome LIMIT 1");
        $chk->execute([':nome' => $nome]);
        $existente = $chk->fetch();
        if ($existente) {
            jsonResponse(['sucesso'=>true, 'id'=>$existente['id'], 'nome'=>$existente['nome'], 'ja_existe'=>true]);
        }

        $stmt = $this->db->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
        $stmt->execute([':nome' => $nome]);
        $id = $this->db->lastInsertId();

        // Retorna lista atualizada
        $lista = $this->db->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
        jsonResponse(['sucesso'=>true, 'id'=>$id, 'nome'=>$nome, 'lista'=>$lista, 'ja_existe'=>false]);
    }

}
