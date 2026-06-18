<?php
include 'vehicleheader.php';
if(isset($_GET['rid']))
{
	extract($_GET);
	$qr1="update reportedwastedisposal set reported_status='Picked UP' where reported_id='$rid'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("vehicleviewreportedwaste.php");
}

?>
<li class="visible" style="max-height: 370px;"> 
					<div class="svg-wrapper">
						<svg viewBox="0 0 1400 800">
							<title>Animated SVG</title>
							<defs>
								<clipPath id="cd-image-1">
									<circle id="cd-circle-1" cx="110" cy="400" r="1364"/>
								</clipPath>
							</defs> 
							<image height='1000px' width="1400px" clip-path="url(#cd-image-1)" xlink:href="images/3.jpeg"></image>
						</svg>
					</div> <!-- .svg-wrapper --> 
					<div class="cd-radial-slider-content">
						<div class="wrapper">
							<div>
								<h2>Clean<span>and Green city</span> </h2>
								<!-- <a href="#about" class="hvr-bounce-to-right read scroll">Read More</a> -->
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
<form method="post">
	<h2 align="center"><u><strong>REPORTED WASTE</strong></u></h2><br><br>
	<table align="center" class="table" style="width: 1000px" >
		<tr>
			<th style="padding: 20px">Place</th>
			<th style="padding: 20px">image</th>
			<th style="padding: 20px">Deposal status</th>
		</tr>
		<tbody>
		<?php
			$q="select * from reportedwastedisposal where vehicle_id='".$_SESSION['vehicle_id']."'";
	 		$res=select($q);
	 		foreach($res as $row)
 		{

 		?>
		<tr>
			<td style="padding: 20px"><?php echo $row['place'] ?></td>
			<td style="padding: 20px"><img src="<?php echo $row['image'] ?>" style="width:150px; height:150px"></img></td>
			<td style="padding: 20px"><?php echo $row['reported_status'] ?></td>
			<?php if($row['reported_status']=='pending') { ?>
			
				<td style="padding: 20px"><a href="?rid=<?php echo $row['reported_id'] ?>" class="btn btn-success pull-right">Picked UP</td>
					
			<?php }
			?>
			
		</tr>
		<?php } ?>
		</tbody>
	</table>
</form>
<br><br>
<?php include 'footer.php';
 ?>