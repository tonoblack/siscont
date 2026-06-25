<?php
defined('APP_NAME') or die('Acesso negado.');

// ============================================================
// app/controllers/UsuariosController.php
// ============================================================

class UsuariosController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(): void {
        $users = $this->db->query("SELECT id,nome,email,perfil,ativo,criado_em FROM usuarios WHERE id != 1 ORDER BY nome")->fetchAll();
        $flash = getFlash();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('usuarios'); }
        csrf_verify();

        $nome   = trim($_POST['nome']   ?? '');
        $email  = trim($_POST['email']  ?? '');
        $senha  = $_POST['senha']       ?? '';
        $perfil = $_POST['perfil']      ?? 'usuario';

        if (empty($nome) || empty($email) || empty($senha) || !in_array($perfil, ['admin','usuario'])) {
            flash('Preencha todos os campos.','danger');
            redirect('usuarios');
        }

        // Verifica duplicata de e-mail
        $chk = $this->db->prepare("SELECT id FROM usuarios WHERE email=? LIMIT 1");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            flash('E-mail já cadastrado.','danger');
            redirect('usuarios');
        }

        $hash = password_hash($senha, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome,email,senha,perfil) VALUES (:n,:e,:s,:p)");
        $stmt->execute([':n'=>$nome,':e'=>$email,':s'=>$hash,':p'=>$perfil]);
        flash('Usuário criado!');
        redirect('usuarios');
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('usuarios'); }
        csrf_verify();

        $id     = (int)($_POST['id'] ?? 0);
        $nome   = trim($_POST['nome']  ?? '');
        $email  = trim($_POST['email'] ?? '');
        $perfil = $_POST['perfil']     ?? 'usuario';
        $ativo  = isset($_POST['ativo']) ? 1 : 0;
        $senha  = $_POST['senha']      ?? '';

        // Protege superadmin
        if ($id === 1) {
            $perfil = 'admin';
            $ativo  = 1;
        }

        $params = [':nome'=>$nome,':email'=>$email,':perfil'=>$perfil,':ativo'=>$ativo,':id'=>$id];

        if (!empty($senha)) {
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=:nome,email=:email,senha=:senha,perfil=:perfil,ativo=:ativo WHERE id=:id");
            $params[':senha'] = password_hash($senha, PASSWORD_BCRYPT);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=:nome,email=:email,perfil=:perfil,ativo=:ativo WHERE id=:id");
        }

        $stmt->execute($params);
        flash('Usuário atualizado!');
        redirect('usuarios');
    }

    public function delete(): void {
        csrf_verify();
        $id = (int)($_GET['id'] ?? 0);

        if ($id === 1) {
            flash('Não é possível excluir o superadmin.','danger');
            redirect('usuarios');
        }

        $this->db->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);
        flash('Usuário excluído.');
        redirect('usuarios');
    }

    public function get(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT id,nome,email,perfil,ativo FROM usuarios WHERE id=? LIMIT 1");
        $stmt->execute([$id]);
        jsonResponse($stmt->fetch() ?: []);
    }
}
