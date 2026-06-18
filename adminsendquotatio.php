<?php
include 'adminheader.php';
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
	<h1 align="center"><u><strong>Send Quotation</strong></u></h1><br><br>
	<table align="center" class="table" style="width: 800px">
		
		<tr><th style="padding: 20px">Amount</th>
		<td><input type="text" name="amt" class="form-control"></td></tr>
		<tr><td align="center" colspan="2" style="padding: 20px"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right"></td></tr>
	</table>
	<br><br><br>
	<table align="center" class="table" style="width: 800px">
		<h2 align="center"><u><strong>View Quotation</strong></u></h2><br>
		<tr>
			<th style="padding: 20px">Type of Waste</th>
			<th style="padding: 20px">Amount</th>
		</tr>
		<tbody>
			
				{% for row in data['viewquotation'] %}
				<tr>
				<td style="padding: 20px">{{row['type_of_waste']}}</td>
				<td style="padding: 20px">{{row['total_amount']}}</td>
				</tr>
				{% endfor %}
		
		</tbody>
		
	</table>
</form>
<?php include 'footer.php';
 ?>