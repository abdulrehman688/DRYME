<?php
include "config.php";
session_start();
//Checking User Logged or Not
// if(empty($_SESSION['user'])){
//  header('location:login.php');
// }


include "header.php"
?>

<style>
    
.panel-title > a:before {
    float: right !important;
    font-family: FontAwesome;
    content:"\f068";
    padding-right: 5px;
}

.panel-title > a.collapsed:before {
    float: right !important;
    content:"\f067";
}
.panel-title > a:hover, 
.panel-title > a:active, 
.panel-title > a:focus  {
    text-decoration:none;
}
.panel-heading {
    padding: 10px 5px;
    border-bottom: 1px solid transparent;
    border-top-right-radius: 3px;
    border-top-left-radius: 3px;
}
.panel {
    margin-bottom: 20px !important;
    background-color: #ffffff;
    border: 1px solid transparent;
    -webkit-box-shadow: 0 1px 1px rgb(0 0 0 / 5%);
    box-shadow: 15px 16px 13px 8px rgb(4 4 4 / 5%);
}
.jumbotron {
    padding-top: 30px;
    padding-bottom: 30px;
    margin-bottom: 30px;
    color: inherit;
    background-color: #00bcd4;
    text-align: center;
    color: #fff;
}



</style>
    <!-- Page Header Start -->
    <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5">
        <div class="container py-5">
            <div class="row align-items-center py-4">
                <div class="col-md-6 text-center text-md-left">
                    <h1 class="mb-4 mb-md-0 text-white">FAQs</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn text-white" href="index.php">Home</a>
                        <i class="fas fa-angle-right text-white"></i>
                        <a class="btn text-white disabled" href="">FAQs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->
<br><br>

    <div class="container">
  <div class="row">
    <div class="col-md-12">
      <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <h2>OUR PRODUCTS & SERVICES</h2><br>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingOne">
            <h4 class="panel-title">
              <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              What laundry products do you sell on your website?
              </a>
            </h4>

          </div>
          <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
            <div class="panel-body">We offer a wide range of laundry products, including detergents, fabric softeners, stain removers, laundry bags, and more, to help you maintain your laundry efficiently at home.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingTwo">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              Are the laundry products you sell eco-friendly and safe for all fabrics?
              </a>
            </h4>

          </div>
          <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
            <div class="panel-body">Yes, we prioritize eco-friendly products that are also gentle on all types of fabrics. Our laundry products are designed to effectively clean while keeping your clothes and the environment in mind.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingThree">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              Do you offer any bundled packages for laundry products?
              </a>
            </h4>

          </div>
          <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
            <div class="panel-body"> Absolutely! We have bundled packages that offer combinations of popular laundry products, allowing you to save on your purchases and ensure you have everything you need for a seamless laundry routine.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingFour">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              Can I purchase laundry products without using your laundry services?
              </a>
            </h4>

          </div>
          <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
            <div class="panel-body">Yes, you can purchase our laundry products independently without using our laundry services. Simply visit our online store, select the products you need, and proceed with your order.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingFive">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              What laundry services do you provide, and how can I avail them?
              </a>
            </h4>

          </div>
          <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
            <div class="panel-body">We offer comprehensive laundry services, including wash, dry, fold, ironing, and dry cleaning. To avail of our services, you can either schedule a pickup through our website or drop off your laundry at our physical location.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingSix">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
              What is the turnaround time for laundry services, and do you offer express options?
              </a>
            </h4>

          </div>
          <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
            <div class="panel-body">Our standard turnaround time is 24 to 48 hours. For urgent requirements, we do offer express options with faster processing and delivery for a nominal additional fee.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingSeven">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
              Can I request special treatment for specific garments or stain removal?
              </a>
            </h4>

          </div>
          <div id="collapseSeven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSeven">
            <div class="panel-body">Yes, we understand that some garments require special attention, and stains might need specific treatment. You can inform us of any special instructions or concerns, and we'll take care of them during the laundry process.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingEight">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
              Do you provide laundry services for large or commercial orders?
              </a>
            </h4>

          </div>
          <div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEight">
            <div class="panel-body">Certainly! We cater to both individual and commercial clients. Whether you have a single bag of laundry or require regular commercial laundry services, we have the capacity and expertise to meet your needs.</div>
          </div>
        </div>


      </div>
    </div>


    
    <div class="col-md-12">
        <br><br><br>
      <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <h2>PURCHASE & RETURNS</h2><br>
       
        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingNine">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
              How can I make a purchase on your website?
              </a>
            </h4>

          </div>
          <div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingNine">
            <div class="panel-body"> Making a purchase is easy! Simply browse our selection of laundry products, add the items you want to your cart, and proceed to the checkout page to complete the purchase by providing your shipping and payment details.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingTen">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
              Are my payment details secure when making a purchase?
              </a>
            </h4>

          </div>
          <div id="collapseTen" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTen">
            <div class="panel-body">Yes, we take the security of your payment details seriously. Our website uses SSL encryption and secure payment gateways to ensure that your financial information is protected during the transaction.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingEleven">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
              What is your policy on returns for laundry products?
              </a>
            </h4>

          </div>
          <div id="collapseEleven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEleven">
            <div class="panel-body">We want you to be completely satisfied with your purchase. If you receive a defective or incorrect laundry product, please contact our customer support within [mention the time frame] of receiving the order, and we'll arrange for a return or exchange.</div>
          </div>
        </div>


        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingTwelve">
            <h4 class="panel-title">
              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
              Can I return or exchange my laundry products if I change my mind?
              </a>
            </h4>

          </div>
          <div id="collapseTwelve" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwelve">
            <div class="panel-body">We offer a hassle-free return and exchange policy within [mention the time frame] of receiving your order. If you change your mind about a product, you can return it in its original condition, and we'll process a refund or exchange.</div>
          </div>
        </div>


      </div>
    </div>
  </div>
</div>
<br><br><br>
<?php include "footer.php"; ?>