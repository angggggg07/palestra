<?php
  $dati = [
    'nome'=>$_GET['nome'],
    'eta'=>$_GET['eta'],
    'frequenza'=>$_GET['frequenza']
  ];

  $prezzi=[
    'giovane_anziano'=>35,
    'adulto'=>45
  ];

  $sconti=[
    'mensile'=>"nessuno sconto",
    'bimestrale'=>"10%",
    'trimestrale'=>"15%",
    'annuale'=>"20%"
  ];

  $prezzo_mensile=($dati['eta']<18||$dati['eta']>64)?$prezzi['giovane_anziano']:$prezzi['adulto'];
  
  $sconto_num = [
    'mensile'=>0,
    'bimestrale'=>0.10,
    'trimestrale'=>0.15,
    'annuale'=>0.20
  ];
  
  $prezzo_annuale=($prezzo_mensile*12)*(1-$sconto_num[$dati['frequenza']]);

  echo "<br><h2 style='text-align:center'>Tabella Sconti</h2>";
  echo "<table border='1' align='center' style='background:white;border-collapse:collapse'>
  <tr><th>Frequenza di pagamento</th><th>Percentuale di sconto</th></tr>";
  
  foreach($sconti as $frequenza=>$sconto)
  {
    echo "<tr><td>".$frequenza."</td><td>$sconto</td></tr>";
  }
  
  echo"</table>";

  echo"<br><h2 style='text-align:center'>Riepilogo Abbonamento</h2>";
  echo"<table border='1' align='center' style='background:white;border-collapse:collapse'>
  <tr><th>Nome</th><th>Età</th><th>Pagamento</th><th>Output</th></tr>
  <tr>
    <td>{$dati['nome']}</td>
    <td>{$dati['eta']}</td>
    <td>".$dati['frequenza']."</td>
    <td>Il prezzo per un anno è di ".round($prezzo_annuale)."€.</td>
  </tr>
  </table>";
?>