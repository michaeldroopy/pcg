 <?php
			$sous_tot_ht = 0;
			$sous_tot_ttc = 0;
			$sous_tot_marge = 0;
			$sous_tot_tva55 = 0;
			$sous_tot_tva20 = 0;
 
			while($row = $sql->fetch(PDO::FETCH_ASSOC)){
				$date_encours = $row['date'];
 
				$ligne .= '<tr><td>'.date_sql($row['date']).'</td>
				<td>'.fprix($row['vente_ht']).'</td>
				<td>'.fprix($row['vente_ttc']).'</td>
				<td>'.fprix($row['tva55']).'</td>
				<td>'.fprix($row['tva20']).'</td>
				<td>'.fprix($row['tot_marge']).'</td>
				</tr>';
				if($date_prec != $date_encours){
					$sous_tot_ht += $row['vente_ht'];
					$sous_tot_ttc += $row['vente_ttc'];
					$sous_tot_marge += $row['tot_marge'];
					$sous_tot_tva55 += $row['tva55'];
					$sous_tot_tva20 += $row['tva20'];
 
					$ligne .= '<tr><td>Total pour le '.date_sql($row['date']).'</td><td>'.fprix($sous_tot_ht).'</td><td>'.fprix($sous_tot_ttc).'</td><td>'.fprix($sous_tot_tva55).'</td><td>'.fprix($sous_tot_tva20).'</td><td>'.fprix($sous_tot_marge).'</td></tr>';
				}
 
			$date_prec = $date_encours;
			}
 
			$ligne .= '</table>';
 
			while($row = $sql->fetch(PDO::FETCH_ASSOC)){
				$date_encours = $row['date'];
 
				$ligne .= '<tr><td>'.date_sql($row['date']).'</td>
				<td>'.fprix($row['vente_ht']).'</td>
				<td>'.fprix($row['vente_ttc']).'</td>
				<td>'.fprix($row['tva55']).'</td>
				<td>'.fprix($row['tva20']).'</td>
				<td>'.fprix($row['tot_marge']).'</td>
				</tr>';
 
				if( !empty($date_encours) && $date_prec != $date_encours ){
 
      				$ligne .= '<tr style="font-weight:bold"><td>Total pour le '.date_sql($date_encours).'</td><td>'.$sous_tot_ht.'</td><td>'.$sous_tot_ttc.'</td><td>'.$sous_tot_tva55.'</td><td>'.$sous_tot_tva20.'</td><td>'.$sous_tot_marge.'</td></tr>';
					$sous_tot_ht = 0;
					$sous_tot_ttc = 0;
					$sous_tot_marge = 0;
					$sous_tot_tva55 = 0;
					$sous_tot_tva20 = 0;
 
					$date_prec = $date_encours;
				}
 
				$sous_tot_ht += $row['vente_ht'];
				$sous_tot_ttc += $row['vente_ttc'];
				$sous_tot_marge += $row['tot_marge'];
				$sous_tot_tva55 += $row['tva55'];
				$sous_tot_tva20 += $row['tva20'];
 
			}
		    $ligne .= '<tr style="font-weight:bold"><td>Total pour le '.date_sql($date_encours).'</td><td>'.$sous_tot_ht.'</td><td>'.$sous_tot_ttc.'</td><td>'.$sous_tot_tva55.'</td><td>'.$sous_tot_tva20.'</td><td>'.$sous_tot_marge.'</td></tr>';
			$ligne .= '</table>';
			return $ligne;
 
$sous_tot_ht += $row['vente_ht'];
$sous_tot_ttc += $row['vente_ttc'];
$sous_tot_marge += $row['tot_marge'];
$sous_tot_tva55 += $row['tva55'];
$sous_tot_tva20 += $row['tva20'];
 
if($date_prec != $date_encours){
 
      $ligne .= '<tr><td>Total pour le '.date_sql($row['date']).'</td><td>'.fprix($sous_tot_ht).'</td><td>'.fprix($sous_tot_ttc).'</td><td>'.fprix($sous_tot_tva55).'</td><td>'.fprix($sous_tot_tva20).'</td><td>'.fprix($sous_tot_marge).'</td></tr>';
 
       $sous_tot_ht = 0;
       $sous_tot_ttc = 0;
       $sous_tot_marge = 0;
       $sous_tot_tva55 = 0;
       $sous_tot_tva20 = 0;
 
       $date_prec = $date_encours;
 
}
			$sous_tot = array(
				'ht' => 0,
				'ttc' => 0,
				'tva55' => 0,
				'tva20' => 0,
				'marge' => 0
				);
			$date_encours = '';
			$date_prec = '';
 
			while($row = $sql->fetch(PDO::FETCH_ASSOC)){
				$date_encours = $row['date'];
 
				if( !empty($date_prec) && $date_prec != $date_encours ){
 
					$ligne .= '<tr>
						<td>Sous-Total du '.$date_prec.'</td>
						<td>'.$sous_tot['ht'].'</td>
						<td>'.$sous_tot['ttc'].'</td>
						<td>'.$sous_tot['tva55'].'</td>
						<td>'.$sous_tot['tva20'].'</td>
						<td>'.$sous_tot['marge'].'</td>
						</tr>'."\n";
 
					$sous_tot = array(
						'ht' => 0,
						'ttc' => 0,
						'tva55' => 0,
						'tva20' => 0,
						'marge' => 0
						);
 
					   $date_prec = $date_encours;
				}
 
				$ligne .= '<tr>
					<td>'.date_sql($row['date']).'</td>
					<td>'.fprix($row['vente_ht']).'</td>
					<td>'.fprix($row['vente_ttc']).'</td>
					<td>'.fprix($row['tva55']).'</td>
					<td>'.fprix($row['tva20']).'</td>
					<td>'.fprix($row['tot_marge']).'</td>
					</tr>'."\n";
 
				$sous_tot['ht'] += $row['vente_ht'];
				$sous_tot['ttc'] += $row['vente_ttc'];
				$sous_tot['tva55'] += $row['tva55'];
				$sous_tot['tva20'] += $row['tva20'];
				$sous_tot['marge'] += $row['tot_marge'];
 
				$date_prec = $date_encours;
			}
			$ligne .= '<tr>
			<td>Sous-Total du '.$date_prec.'</td>
			<td>'.$sous_tot['ht'].'</td>
			<td>'.$sous_tot['ttc'].'</td>
			<td>'.$sous_tot['tva55'].'</td>
			<td>'.$sous_tot['tva20'].'</td>
			<td>'.$sous_tot['marge'].'</td>
			</tr>'."\n";
			$ligne .= '</table>';
?>