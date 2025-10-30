<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
    
    <title> Invoice</title>
    
    <link rel='stylesheet' type='text/css' href='css/style.css' />
    <link rel='stylesheet' type='text/css' href='css/print.css' media="print" />
    <script type='text/javascript' src='js/jquery-1.3.2.min.js'></script>
    <script type='text/javascript' src='js/example.js'></script>

</head>

<body>

    <div id="page-wrap">

        <p id="header">Invoice</p>
        
        <div id="identity">
            <div class="text">
                <div id="logo">

              <div id="logoctr">
                <a href="javascript:;" id="change-logo" title="Change logo">Change Logo</a>
                <a href="javascript:;" id="save-logo" title="Save changes">Save</a>
                <a href="javascript:;" id="delete-logo" title="Delete logo">Delete Logo</a>
                <a href="javascript:;" id="cancel-logo" title="Cancel changes">Cancel</a>
              </div>

              <div id="logohelp">
                <input id="imageloc" type="text" size="50" value="" /><br />
                (max width: 540px, max height: 100px)
              </div>
              <img id="image" src="url(images/brand/dirise_logo.png)" alt="logo" />
            </div>
            </div>
        
            <!-- <textarea id="address">
            Pages/Invoice
        </textarea> -->

            
        
        </div>

            <div id="identity">
            <div class="text">
                #INV-1
                <div id="date">
              Date: 27 May 2022
            </div>
            </div>
        
            <!-- <textarea id="address">
            Pages/Invoice
        </textarea> -->

            
        
        </div>
        
        <div style="clear:both"></div>
        
        <div id="customer">

            <p id="customer-title">Invoice To:</p><br>
          
         <!--    <table id="meta">
                <tr>
                    <td class="meta-head">Invoice #</td>
                    <td><textarea>000123</textarea></td>
                </tr>
                <tr>

                    <td class="meta-head">Date</td>
                    <td><textarea id="date">December 15, 2009</textarea></td>
                </tr>
                <tr>
                    <td class="meta-head">Amount Due</td>
                    <td><div class="due">$875.00</div></td>
                </tr>

            </table> -->
        
        </div>
         <p id="customer-titlee"><br>
            Ls Nagar, Vidyadharnagar, jaipur<br>
India<br>
Rajasthan<br>
Jaipur<br>
302050<br>
testuser@gmail.com</p>
        <table id="items">
        <thead id="thead">
          <tr>
              <th>ITEM</th>
              <th>QUANTITY</th>
              <th>UNIT PRICE    </th>
              <th>SUB TOTAL</th>
          </tr>
          </thead>
          <tr class="item-row">
              <td class="item-name"><p>Dummy product</p>
              </td>
              <td class="qty"><p>6</p></td>
              <td><p class="cost">$10</p></td>
              <td><p class="price">$60</p></td>
          </tr>
          
          <tr class="item-row">
              <td class="item-name">
                <div class="delete-wpr"><p></p></div></td>

              <td class="description"><p></p></td>
              <td><b>SHIPPING PRICE</b></td>
              <td><b>$2</b></td>
          </tr>

           <tr class="item-row">
              <td class="item-name">
                <div class="delete-wpr"><p></p></div></td>
              <td class="description"></td>
                <td><b>TOTAL</b></td>
              <td> <b>$62</b> </td>

          </tr>
        
        </table>
    </div>
    
</body>

</html>



<style type="text/css">
    /*
     CSS-Tricks Example
     by Chris Coyier
     http://css-tricks.com
*/
    #page-wrap {
    width: 800px;
    background: aliceblue;
    margin: 0 auto;
    padding: 30px;
    width: 50%;
}

    thead#thead {
    background-color: #dde1ed;
}
    #span{
        color: #f1f1f9;
    }
     td { }
    
.btn {
    border: 0;
  background: #0774f8;
  background-image: -webkit-linear-gradient(top, #0774f8, #2980b9);
  background-image: -moz-linear-gradient(top, #0774f8, #2980b9);
  background-image: -ms-linear-gradient(top, #0774f8, #2980b9);
  background-image: -o-linear-gradient(top, #0774f8, #2980b9);
  background-image: linear-gradient(to bottom, #0774f8, #2980b9);
  -webkit-border-radius: 10;
  -moz-border-radius: 10;
  border-radius: 10px;
  font-family: Arial;
  color: #ffffff;
      font-size: 14px;
    padding: 8px 17px 8px 17px;
  text-decoration: none;
}

.btn:hover {
  background: #3cb0fd;
  background-image: -webkit-linear-gradient(top, #3cb0fd, #3498db);
  background-image: -moz-linear-gradient(top, #3cb0fd, #3498db);
  background-image: -ms-linear-gradient(top, #3cb0fd, #3498db);
  background-image: -o-linear-gradient(top, #3cb0fd, #3498db);
  background-image: linear-gradient(to bottom, #3cb0fd, #3498db);
  text-decoration: none;
}

    th {
    text-align: left;
}
    .text{
         margin-bottom: 25px;
    }
div#date {
    text-align: right;
   
}
* { margin: 0; padding: 0; }
body { font-family: IBM Plex Sans,sans-serif;
    font-size: 13px;
    font-weight: 400;}
#page-wrap { width: 800px; margin: 0 auto; }

p { border: 0; font: 14px Georgia, Serif; overflow: hidden; resize: none; }
table { border-collapse: collapse; }
table td, table th { padding: 5px; }

#header {     height: 15px;
    /* width: 100%; */
    /* background: #222; */
    /* text-align: center; */
    color: black;
    font: bold 15px Helvetica, Sans-Serif;
    text-decoration: uppercase;
    /* letter-spacing: 20px; */
    padding: 8px 0px; }

#address { width: 250px; height: 150px; float: left; }
#customer { overflow: hidden; }

#logo { text-align: right; float: right; position: relative; margin-bottom: 25px; border: 1px solid #fff; max-width: 540px; max-height: 100px; overflow: hidden; }
#logo:hover, #logo.edit { border: 1px solid #000; margin-top: 0px; max-height: 125px; }
#logoctr { display: none; }
#logo:hover #logoctr, #logo.edit #logoctr { display: block; text-align: right; line-height: 25px; background: #eee; padding: 0 5px; }
#logohelp { text-align: left; display: none; font-style: italic; padding: 10px 5px;}
#logohelp input { margin-bottom: 5px; }
.edit #logohelp { display: block; }
.edit #save-logo, .edit #cancel-logo { display: inline; }
.edit #image, #save-logo, #cancel-logo, .edit #change-logo, .edit #delete-logo { display: none; }
#customer-title { font-size: 20px; font-weight: bold; float: left; }

#meta { margin-top: 1px; width: 300px; float: right; }
#meta td { text-align: right;  }
#meta td.meta-head { text-align: left; background: #eee; }
#meta td p { width: 100%; height: 20px; text-align: right; }

#items { clear: both; width: 100%; margin: 30px 0 0 0px;  }
#items p { width: 80px; height: 50px; }
#items tr.item-row td {  border: 2px solid #94a9bb4d; vertical-align: top; }
#items td.description { width: 300px; }
#items td.item-name { width: 175px; }
#items td.description p, #items td.item-name p { width: 100%; }
#items td.total-line { border-right: 0; text-align: right; }
#items td.total-value { border-left: 0; padding: 10px; }
#items td.total-value p { height: 20px; background: none; }
#items td.balance { background: #eee; }
#items td.blank { border: 0; }

#terms { text-align: right; margin: 20px 0 0 0; }
#terms h5 { text-transform: uppercase; font: 13px Helvetica, Sans-Serif; letter-spacing: 10px;  padding: 0 0 8px 0; margin: 0 0 8px 0; }
#terms p { width: 100%; text-align: center;}


.delete-wpr { position: relative; }

    
</style>