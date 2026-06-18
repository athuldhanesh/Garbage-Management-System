<?php 
include "customerheader.php";
extract($_GET);
 ?>
<?php 
if(isset($_POST['pay'])){

    extract($_POST);
  
   	
    $id=insert($_SESSION['waste']);
    echo $q="insert into payments values(null,'".$_SESSION['customer_id']."','$id','waste',curdate())";
    insert($q);
    alert("Payment Successfully");
    return redirect("customerhome.php");

   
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
			


<div class="ftco-blocks-cover-1">
      <div class="site-section-cover overlay" style="background-image: url('images/hero_1.jpg');height: 800px;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-5" data-aos="fade-right">
            	<br><br><br><br>

<center>




        <style type="text/css">
        td{background-color: transparent;font-weight: 2px;color: black}
        hr{border-color: orange}
        #b {
            border: 1px solid grey; 
            padding: 10px;
        }
    </style>


    <div align="center">

        <form method="post">
            <h2> Payment Page </h2> <hr> 
            <table style="width: 400px;" class="table table-borderless" id="b"> 
                <tr> 
                    <td>PAYMENT DETAILS</td> 
                    <td><img src="images/ccard.jpg" style="width:100%"/></td>

                </tr>
                <tr> 
                    <td colspan="2"> <small>CARD NUMBER</small><br> 
                        <input type="text" placeholder="Enter a valid card number"  class="form-control"  pattern="[0-9]{16}" title="Enter 16 digit Card number">
                    </td> 
                </tr>
                <tr> 

                    <td > <small>CVV</small><br> 
                        <input type="password" placeholder="CVV"  class="form-control"  pattern="[0-9]{3}" title="Enter 3 digit CV number">
                    </td> 
                    <td> <small>EXPIRATION DATE</small><br> 
                        <input type="text" placeholder="MM/YY"  class="form-control"  pattern="[0-9,/]{5}" title="Enter 3 digit CV number"> 
                    </td>


                </tr>
                <tr> 
                    <td colspan="2"> <small>CARD HOLDER</small><br> 
                        <input type="text" placeholder="Name on card"  class="form-control" data-valid='only-text'  > </td>
                    </tr>
                   <?php $q="select * from fares";
                    $res=select($q);
                    ?>
                    <tr><td colspan="2"> <small>AMOUNT</small><br>
                    
                     <input type="text" name="amount" placeholder="Amount" value="<?php echo $res[0]['fareamount'];?>" readonly=""></td></tr>
                 
                    
                        <!-- <tr><td><input type="radio" name="type" value="online" required="">Pay Online<br></td></tr> -->
                 <tr> 
                            <td colspan="2">
                                <input type="submit" value="ONLINE PAYMENT"  class="btn btn-success" style="width: 100%" name="pay"> 
                            </td>
                </tr> 
                
                                        

                        </table>
                    
                   
                    </div>
                </form>
                <hr> 
            </center>
            </div></div>
</div>
</div>
<?php 
include "footer.php";
 ?>
          