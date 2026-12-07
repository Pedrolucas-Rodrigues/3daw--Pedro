<?php
require_once __DIR__.'/config/conexao.php'; require_once __DIR__.'/includes/auth.php';
$pageTitle='Início';
$entrada=$_GET['entrada'] ?? date('Y-m-d', strtotime('+1 day')); $saida=$_GET['saida'] ?? date('Y-m-d', strtotime('+2 days'));
$validDates = (bool)(strtotime($entrada) && strtotime($saida) && $saida>$entrada);
$sql="SELECT q.*, COUNT(c.id) AS total_camas, COALESCE(SUM(c.valor_diaria),0) AS valor_quarto
      FROM quartos q LEFT JOIN camas c ON c.quarto_id=q.id AND c.status='disponivel'
      WHERE q.status='ativo' GROUP BY q.id ORDER BY q.numero";
$quartos=$pdo->query($sql)->fetchAll();
if ($validDates) {
    $conf=$pdo->prepare("SELECT DISTINCT rc.cama_id FROM reserva_camas rc JOIN reservas r ON r.id=rc.reserva_id WHERE r.status IN ('pendente','confirmada') AND r.data_entrada < ? AND r.data_saida > ?");
    $conf->execute([$saida,$entrada]); $ocupadas=array_column($conf->fetchAll(),'cama_id');
} else $ocupadas=[];
require __DIR__.'/includes/header.php';
?>
<section class="hero"><div class="hero-copy"><span class="eyebrow">BEM-VINDO AO ALMEIDÃO</span><h1>Um lugar confortável<br>para chamar de <em>seu.</em></h1><p>Escolha suas camas, organize sua estadia e aproveite a tranquilidade de se sentir em casa.</p><a class="button" href="#acomodacoes">Ver acomodações <span>↓</span></a></div><div class="hero-art"><div class="sun"></div><div class="building"><div class="window"></div><div class="window"></div><div class="door"></div></div><div class="plant">✦</div></div></section>
<section class="section" id="acomodacoes"><div class="section-heading"><div><span class="eyebrow">ACOMODAÇÕES</span><h2>Encontre seu espaço</h2><p>Reserve uma cama ou selecione todas para ficar com o quarto inteiro.</p></div></div>
<form class="date-filter" method="get"><label>Entrada<input type="date" name="entrada" value="<?=h($entrada)?>" required></label><label>Saída<input type="date" name="saida" value="<?=h($saida)?>" required></label><button class="button" type="submit">Ver disponibilidade</button></form>
<?php if(!$validDates): ?><div class="notice error">Informe datas válidas. A saída deve ser depois da entrada.</div><?php endif; ?>
<div class="room-grid">
<?php foreach($quartos as $q):
 $stmt=$pdo->prepare("SELECT c.* FROM camas c WHERE c.quarto_id=? AND c.status='disponivel' ORDER BY c.id"); $stmt->execute([$q['id']]); $beds=$stmt->fetchAll(); $available=[]; foreach($beds as $b) if(!in_array($b['id'],$ocupadas)) $available[]=$b;
 $total=array_sum(array_column($available,'valor_diaria'));
?>
<article class="room-card"><div class="room-visual"><span class="room-number">QUARTO <?=h($q['numero'])?></span><div class="bed-illustration"><span></span><span></span><span></span></div><span class="capacity">⌂ <?=count($available)?> cama(s) disponível(is)</span></div><div class="room-content"><h3><?=h($q['descricao'] ?: 'Quarto '.$q['numero'])?></h3><p><?=h($q['caracteristicas'])?></p><div class="room-meta"><span><?=h($q['capacidade'])?> lugares</span><strong><?=money($total)?> <small>/ noite todas as camas</small></strong></div>
<?php if($validDates && count($available)>0): ?><a class="button button-full" href="<?=h(url('reservar.php?quarto='.$q['id'].'&entrada='.urlencode($entrada).'&saida='.urlencode($saida)))?>">Escolher camas</a><?php else: ?><button class="button button-full" disabled><?=!$validDates?'Escolha as datas':'Sem camas disponíveis'?></button><?php endif; ?></div></article>
<?php endforeach; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
