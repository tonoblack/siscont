<?php
defined('APP_NAME') or die('Acesso negado.');

class CaixaController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Verifica se caixa está aberto — usado em todo o sistema
    public static function caixaAberto(): ?array {
        try {
            $db   = Database::getInstance();
            $stmt = $db->query("SELECT * FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
            return $stmt->fetch() ?: null;
        } catch(Exception $e) {
            return null;
        }
    }

    // Tela de abertura de caixa
    public function index(): void {
        $caixa    = self::caixaAberto();
        $historico = $this->db->query("
            SELECT c.*, u.nome AS usuario_nome,
                   uf.nome AS fechado_nome
            FROM caixa c
            JOIN usuarios u ON u.id = c.aberto_por
            LEFT JOIN usuarios uf ON uf.id = c.fechado_por
            ORDER BY c.id DESC LIMIT 10
        ")->fetchAll();
        $flash = getFlash();
        require __DIR__ . '/../views/caixa/index.php';
    }

    // Abrir caixa com saldo inicial
    public function abrir(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('caixa'); }
        csrf_verify();
        apenasAdmin();

        $saldo = str_replace(['.', ','], ['', '.'], $_POST['saldo_inicial'] ?? '0');
        $saldo = (float)$saldo;

        // Saldo negativo permitido

        // Fecha qualquer caixa aberto antes
        $this->db->prepare("UPDATE caixa SET status='fechado', fechado_em=NOW(), fechado_por=:uid WHERE status='aberto'")
                 ->execute([':uid' => $_SESSION['usuario_id']]);

        // Abre novo caixa
        $stmt = $this->db->prepare("
            INSERT INTO caixa (saldo_inicial, aberto_por, status)
            VALUES (:saldo, :uid, 'aberto')
        ");
        $stmt->execute([':saldo' => $saldo, ':uid' => $_SESSION['usuario_id']]);

        // Registra saldo inicial como movimentação se diferente de 0
        if ($saldo != 0) {
            $cat = $this->db->query("SELECT id FROM categorias WHERE nome='Saldo Inicial' LIMIT 1")->fetch();
            if (!$cat) {
                $this->db->prepare("INSERT INTO categorias (nome) VALUES ('Saldo Inicial')")->execute();
                $cat_id = $this->db->lastInsertId();
            } else {
                $cat_id = $cat['id'];
            }

            $tipo_mov = $saldo > 0 ? 'credito' : 'debito';
            $this->db->prepare("
                INSERT INTO movimentacoes (tipo, descricao, valor, categoria_id, data_mov, usuario_id)
                VALUES (:tipo, 'Saldo Inicial de Abertura', :valor, :cat_id, CURDATE(), :uid)
            ")->execute([':tipo' => $tipo_mov, ':valor' => abs($saldo), ':cat_id' => $cat_id, ':uid' => $_SESSION['usuario_id']]);
        }

        flash('Caixa aberto com sucesso! Saldo inicial: R$ ' . number_format($saldo, 2, ',', '.'));
        redirect('dashboard');
    }

    // Fechar caixa (opcional)
    public function fechar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('caixa'); }
        csrf_verify();
        apenasAdmin();

        $caixa = self::caixaAberto();
        if (!$caixa) { flash('Nenhum caixa aberto.', 'warning'); redirect('caixa'); }

        // Calcular totais do período
        $totais = $this->db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END),0) AS total_credito,
                COALESCE(SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END),0) AS total_debito,
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo_mov,
                COUNT(*) AS total_mov
            FROM movimentacoes
            WHERE criado_em >= :aberto_em
        ");
        $totais->execute([':aberto_em' => $caixa['aberto_em']]);
        $t = $totais->fetch();

        // Resumo por categoria
        $cats = $this->db->prepare("
            SELECT c.nome, m.tipo,
                   COUNT(*) AS qtd,
                   SUM(m.valor) AS total
            FROM movimentacoes m
            JOIN categorias c ON c.id = m.categoria_id
            WHERE m.criado_em >= :aberto_em
            GROUP BY c.id, c.nome, m.tipo
            ORDER BY m.tipo, total DESC
        ");
        $cats->execute([':aberto_em' => $caixa['aberto_em']]);
        $por_cat = $cats->fetchAll();

        $saldo_final = $caixa['saldo_inicial'] + $t['saldo_mov'];
        $periodo     = date('Y-m');

        $resumo = [
            'total_credito' => $t['total_credito'],
            'total_debito'  => $t['total_debito'],
            'total_mov'     => $t['total_mov'],
            'por_categoria' => $por_cat,
        ];

        // Salva fechamento
        $this->db->prepare("
            INSERT INTO fechamentos (caixa_id, periodo, saldo_inicial, total_credito, total_debito, saldo_final, resumo_json, fechado_por)
            VALUES (:cid, :per, :si, :tc, :td, :sf, :rj, :uid)
        ")->execute([
            ':cid' => $caixa['id'],
            ':per' => $periodo,
            ':si'  => $caixa['saldo_inicial'],
            ':tc'  => $t['total_credito'],
            ':td'  => $t['total_debito'],
            ':sf'  => $saldo_final,
            ':rj'  => json_encode($resumo),
            ':uid' => $_SESSION['usuario_id'],
        ]);

        // Fecha caixa
        $this->db->prepare("UPDATE caixa SET status='fechado', fechado_em=NOW(), fechado_por=:uid WHERE id=:id")
                 ->execute([':uid' => $_SESSION['usuario_id'], ':id' => $caixa['id']]);

        flash('Caixa fechado com sucesso!');
        redirect('caixa');
    }

    // Imprimir resumo de fechamento
    public function imprimir(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("
            SELECT f.*, c.saldo_inicial, c.aberto_em,
                   u.nome AS fechado_nome
            FROM fechamentos f
            JOIN caixa c ON c.id = f.caixa_id
            JOIN usuarios u ON u.id = f.fechado_por
            WHERE f.id = ?
        ");
        $stmt->execute([$id]);
        $fechamento = $stmt->fetch();
        if (!$fechamento) { flash('Fechamento não encontrado.', 'danger'); redirect('caixa'); }

        $fechamento['resumo'] = json_decode($fechamento['resumo_json'], true);
        require __DIR__ . '/../views/caixa/imprimir.php';
    }

    // RESET do sistema (só admin)
    public function reset(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('caixa'); }
        csrf_verify();
        apenasAdmin();

        $confirma = $_POST['confirma'] ?? '';
        if ($confirma !== 'RESETAR') {
            flash('Digite RESETAR para confirmar.', 'danger');
            redirect('caixa');
        }

        // Desativa FKs temporariamente
        $this->db->exec("SET FOREIGN_KEY_CHECKS=0");
        $this->db->exec("TRUNCATE TABLE movimentacoes");
        $this->db->exec("TRUNCATE TABLE relatorios_historico");
        $this->db->exec("TRUNCATE TABLE fechamentos");
        $this->db->exec("DELETE FROM categorias WHERE id > 0");
        $this->db->exec("ALTER TABLE categorias AUTO_INCREMENT = 1");
        $this->db->exec("TRUNCATE TABLE caixa");
        $this->db->exec("SET FOREIGN_KEY_CHECKS=1");

        flash('Sistema resetado com sucesso! Abra o caixa para começar.');
        redirect('caixa');
    }

    public function getFechamentoByCaixa(int $caixa_id): ?array {
        $stmt = $this->db->prepare("SELECT id FROM fechamentos WHERE caixa_id=? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$caixa_id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }
}
