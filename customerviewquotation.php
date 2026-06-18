<?php
include 'customerheader.php';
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
	
	<h2 align="center"><u><strong>VIEW Quotation</strong></u></h2><br><br>
	<table align="center" class="table"  style="width: 800px">
		
		<tr>
			<th style="padding: 20px">Amount</th>
			<th style="padding: 20px">Date</th>
		</tr>
		<tbody>
		<?php
			$q="select * from proposal where custom_waste_id='$id'";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
		<tr>
			<td style="padding: 20px"><?php echo $row['total_amount'] ?></td>
			<td style="padding: 20px"><?php echo $row['proposal_date'] ?></td>
			<td style="padding: 20px"><a href="customerpaymentproposal.php?id=<?php echo $id ?>&pid=<?php echo $row['proposal_id'] ?>&amt=<?php echo $row['total_amount'] ?>" class="btn btn-success pull-right">Make Payment</td>
		</tr>
		<?php } ?>
		</tbody>
	</table>
</form>
<?php
include 'footer.php';
?>
