<?php include 'adminheader.php';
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
	<h2 align="center"><u><strong>VIEW CUSTOM WASTE</strong></u></h2>
	<table align="center" class="table" style="width: 1200px" >
		<tr>
			<th style="padding: 20px">customer name</th>
			<th style="padding: 20px">Type of waste</th>
			<th style="padding: 20px">waste image</th>
			<th style="padding: 20px">Place</th>
			<th style="padding: 20px">Total kg</th>
			<th style="padding: 20px">Request date</th>
			<th style="padding: 20px">Request status</th>
		</tr>
		<tbody>
		<?php
			$q="select * from customwaste inner join customer using (customer_id)";
	 		$res=select($q);
	 		foreach($res as $row)
 		{

 		?>
		<tr>
			<td style="padding: 20px"><?php echo $row['fname'] ?> <?php echo $row['lname'] ?></td>
			<td style="padding: 20px"><?php echo $row['type_of_waste'] ?></td>
			<td><img src="<?php echo $row['image'] ?>" width="250px" height="250px"></img></td>
			<td style="padding: 20px"><?php echo $row['place'] ?></td>
			<td style="padding: 20px"><?php echo $row['total_kg'] ?></td>
			<td style="padding: 20px"><?php echo $row['request_date']?></td>
			<td style="padding: 20px"><?php echo $row['request_status'] ?></td>
			<?php if($row['request_status']=='pending') { ?>
			
			<td style="padding: 20px"><a href="adminsendquotation.php?id=<?php echo $row['custom_waste_id'] ?>" class="btn btn-success pull-right">Send Quotation</td>
				<?php
			}?>
			<td><a href="https://maps.google.com?q=<?php echo $row['Latitude']?>,<?php echo $row['Longitude']?>" target="_blank" class="btn btn-success ">Track Vehicle</a></td>
			
		</tr>
		<?php } ?>
		</tbody>
	</table>
</form>
<?php include 'footer.php';
 ?>