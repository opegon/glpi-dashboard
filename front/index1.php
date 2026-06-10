<?php
global $DB, $CFG_GLPI;


global $DB;

Session::checkLoginUser();

$userID = $_SESSION['glpiID'];

# entity in index
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$userID."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '') { 	
	//if($sel_ent == '') { 	
   //$sel_ent1 = explode(",",$sel_ent);
	$entities = $_SESSION['glpiactiveentities'];
	$sel_ent = implode(",",$entities);		
	$query = "SELECT name FROM glpi_entities WHERE id IN (".$sel_ent.")";
	$result = $DB->doQuery($query);
	$ent_name1 = $DB->result($result,0,'name');
	if(count($entities)>1) {
		$ent_name = __('Tickets Statistics','dashboard');
	} else {
		$ent_name = __('Tickets Statistics','dashboard')." :  ". $ent_name1 ;
	}		
}

elseif(strstr($sel_ent,",")) { 	
	$ent_name = __('Tickets Statistics','dashboard');
}

else {
	$query = "SELECT name FROM glpi_entities WHERE id IN (".$sel_ent.")";
	$result = $DB->doQuery($query);
	$ent_name1 = $DB->result($result,0,'name');
	$ent_name = __('Tickets Statistics','dashboard')." :  ". $ent_name1 ;
}

# years in index
$sql_y = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'num_years' AND users_id = ".$userID."";
$result_y = $DB->doQuery($sql_y);
$num_years = $DB->result($result_y,0,'value');

if($num_years == '') {
	$num_years = 0;
}

# color theme
$sql_theme = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'theme' AND users_id = ".$userID."";
$result_theme = $DB->doQuery($sql_theme);
$theme = $DB->result($result_theme,0,'value');
$style = $theme;

if($theme == '' || substr($theme,0,5) == 'skin-' ) {
	$theme = 'material.css';
	$style = 'material.css';
}

$_SESSION['theme'] = $theme;
$_SESSION['style'] = $theme;


# background
$sql_back = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'back' AND users_id = ".$userID."";
$result_back = $DB->doQuery($sql_back);
$back = $DB->result($result_back,0,'value');

if($back == '') {
	$back = 'bg1.jpg';	
}
$_SESSION['back'] = $back;


# charts colors 
$sql_colors = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'charts_colors' AND users_id = ".$userID."";
$result_colors = $DB->doQuery($sql_colors);
$colors = $DB->result($result_colors,0,'value');

if($colors == '') {
	$colors = 'default.js';	
}

$_SESSION['charts_colors'] = $colors;

    switch (date("m")) {
	    case "01": $mes = __('January','dashboard'); break;
	    case "02": $mes = __('February','dashboard'); break;
	    case "03": $mes = __('March','dashboard'); break;
	    case "04": $mes = __('April','dashboard'); break;
	    case "05": $mes = __('May','dashboard'); break;
	    case "06": $mes = __('June','dashboard'); break;
	    case "07": $mes = __('July','dashboard'); break;
	    case "08": $mes = __('August','dashboard'); break;
	    case "09": $mes = __('September','dashboard'); break;
	    case "10": $mes = __('October','dashboard'); break;
	    case "11": $mes = __('November','dashboard'); break;
	    case "12": $mes = __('December','dashboard'); break;
    }

   switch (date("w")) {
	    case "0": $dia = __('Sunday','dashboard'); break;    
	    case "1": $dia = __('Monday','dashboard'); break;
	    case "2": $dia = __('Tuesday','dashboard'); break;
	    case "3": $dia = __('Wednesday','dashboard'); break;
	    case "4": $dia = __('Thursday','dashboard'); break;
	    case "5": $dia = __('Friday','dashboard'); break;
	    case "6": $dia = __('Saturday','dashboard'); break;  
    }
    
//user image and name
	$sql_photo = "SELECT picture, name FROM glpi_users WHERE id = $userID ";	
	$res_photo = $DB->doQuery($sql_photo);
	$pic = $DB->result($res_photo,0,'picture');
	
	$photo_url = User::getURLForPicture($pic);      

// admin-only screen (the per-technician view was removed with the rest
// of the graphs/ pages)
Session::checkRight("profile", READ);

?>

<!DOCTYPE html>
<html>
<head>
    <title>GLPI - Dashboard - Home</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	 <meta http-equiv="Pragma" content="public">

    <link rel="icon" href="img/dash.ico" type="image/x-icon" />
	 <link rel="shortcut icon" href="img/dash.ico" type="image/x-icon" />    
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/material.min.css" rel="stylesheet">	  

    <!-- Styles -->   
    <!-- Color theme -->       		   
    <link rel="stylesheet" type="text/css" href="css/layout.css">
    
     <!-- this page specific styles -->
    <link rel="stylesheet" href="css/compiled/index.css" type="text/css" media="screen" />    

    <!--[if lt IE 9]>
      <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <link href="css/styles.css" rel="stylesheet" type="text/css" />
    <link href="css/style-dash.css" rel="stylesheet" type="text/css" />
    <link href="css/dashboard.css" rel="stylesheet" type="text/css" />
    <link href="css/yamm.css" rel="stylesheet" type="text/css" />  
 
	<script src="js/jquery.js"></script>
	<script src="js/menu.js"></script>
	<script src="js/material.min.js"></script>      		
	
<script type="text/javascript">
	function setIframeHeight(iframe) {
	    if (iframe) {
	        var iframeWin = iframe.contentWindow || iframe.contentDocument.parentWindow;
	        if (iframeWin.document.body) {
	            iframe.height = iframeWin.document.documentElement.scrollHeight + 3000 || iframeWin.document.body.scrollHeight + 3000;
	        }
	    }
	};
	
	$(window).load(function () {
		setIframeHeight(document.getElementById('iframe1'));
	});	
		

	$(function($) {
		var options = {
		timeNotation: '24h',
		am_pm: true,
		fontSize: '14px'
	}
		$('#clock').jclock(options);
	});	
	
</script>    
   <!-- <link href="less/style.less" rel="stylesheet"  title="lessCss" id="lessCss"> -->

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
     <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
     <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
     <![endif]-->         
     <!-- <link href="fonts/fonts.css" rel="stylesheet" type="text/css" /> -->     
  	 <?php 
 	 	echo '<link rel="stylesheet" type="text/css" href="./css/skin-'.$theme.'">'; 
	 	echo '<link rel="stylesheet" type="text/css" href="./css/style-'.$style.'">';
 	 ?>  	  	 
</head>

	<?php
	if($theme == 'trans.css') {		
	   	echo "<body style=\"background: url('./img/".$back."') no-repeat top center fixed; \">";
   	}
	else {
   		echo "<body style='background-color: #e5e5e5;'>";
   	}	 
   ?>

   <div class="site-holder">
		<!-- top -->
		<nav class="navbar navbar-default nav-delighted" role="navigation" >
          <!-- Brand and toggle get grouped for better mobile display -->
           <div class="navbar-header" style="color:#fff;" >
               <a class="navbar-brand hidden-xs" href="<?php echo $CFG_GLPI['url_base'].'/front/ticket.php';?>" target="_blank" style="width: 290px; margin-left: -55px; margin-top:-2px;">
						 
                  <span style="font-size:18px;"><?php echo '<img src='. $photo_url .' alt="" title="Upload photo in user profile" class="avatar" style="height: 40px; margin-left: 0px; " />&nbsp;&nbsp;'; ?><?php echo $_SESSION["glpifirstname"];?></span>                  
                	</a>          	
           </div>
				<!-- NAVBAR LEFT  -->					
				<div id="navbar-left" class="nav navbar-nav pull-left hidden-xs" style="margin-top: 20px;"> 					    
		        <a href="index.php" style="margin-top:6px; margin-left: 30px;">           
		            <span class="name" style="color: #FFF; font-size:14pt;">
		                GLPI - <?php echo $ent_name; ?>
		            </span>            
		        </a>					    
				</div>
             								
				<!-- /NAVBAR LEFT -->					
				<ul class="nav navbar-nav pull-right hidden-xs">
					<li id="header-user" style="color:#FFF; font-size:10pt; margin-top:8px; margin-right:15px;">										
						<span class="username">		
							<?php if(isset($newversion)) echo $newversion; ?>					
							<script type="text/javascript">
								var d_names = <?php echo '"'.$dia.'"' ; ?>;
								var m_names = <?php echo '"'.$mes.'"' ; ?>;									
								var d = new Date();
								var curr_day = d.getDay();
								var curr_date = d.getDate();
								var curr_month = d.getMonth();
								var curr_year = d.getFullYear();									
								document.write("<i class='fa fa-calendar' style='color:#fff;'> </i><span style='font-size:14px;'>  " + d_names + ", " + curr_date + " " + m_names + " " + curr_year +"</span>" );							
							</script> 
						</span><p>
						<span id="clock" style="float:right;"></span>																				
					</li>
				</ul>     
		     <!-- /.navbar-collapse -->																																						               
           	<!-- Collect the nav links, forms, and other content for toggling -->
            	<div class="collapse navbar-collapse">
               	<ul class="nav navbar-nav navbar-right">
                  	<li></li>
                    <li></li>
                  </ul>                     
               </div>
            <!-- /.navbar-collapse -->                         
		</nav>
               
<!-- Demo navbar -->
    <div class="navbar yamm navbar-default nav-delighted" id="menuHeader"> 
    
        <div class="navbar-header" >
          <button id="btn-collapse" type="button" data-toggle="collapse" data-target="#navbar-collapse-1" class="navbar-toggle"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
        </div>    
    
        <div id="navbar-collapse-1" class="navbar-collapse collapse">
          <ul class="nav navbar-nav">
                   
          <!--<li class="nav-link"><span onclick="location.href=('index.php')"><a href="#" data-toggle="dropdown" class="dropdown-toggle nav-icon"><i class='fa fa-dashboard'></i>&nbsp;Dashboard</a></span></li>-->
          <li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="location.href=('index.php')"><i class='fa fa-dashboard'></i>&nbsp; Dashboard</span></a></li>

           <!-- Classic dropdown -->            
            <li class="dropdown menu"><a href="#" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="window.open('./tickets/tickets.php','_blank');"><i class='fa fa-edit'></i>&nbsp;<?php echo __('Tickets','dashboard');?></span></a></li>
 
            
            <!-- Classic dropdown -->	            
			<!--<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="window.open('./metrics/index.php','self');"><i class='fa fa-line-chart'></i>&nbsp; <?php echo __('Metrics','dashboard');?></span></a>-->
			<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1"><i class='fa fa-line-chart'></i>&nbsp;<?php echo __('Metrics','dashboard');?>&nbsp;<b class="caret"></b></span></a>
              <ul role="menu" class="dropdown-menu">
                <li><a tabindex="-1" href="./metrics/index.php" target="_blank"> <?php echo __('Overall','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./metrics/select_ent.php" target="_blank"> <?php echo __('by Entity','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./metrics/select_grupo.php" target="_blank">  <?php echo __('by Group','dashboard'); ?> </a></li>                
              </ul>			
			</li>			
						
 
          </ul>     
			 
			 <!-- Right aligned menu below button -->
			<button id="demo-menu-lower-right" class="mdl-button mdl-js-button mdl-button--icon pull-right" style="margin-top:6px;" ></button>
			
			<ul class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect" for="demo-menu-lower-right" style="color:#888 !important;" >
			  <li class="mdl-menu__item"><span onclick="window.open('./config.php','iframe1');"><a href="#" data-toggle="dropdown" class="dropdown-toggle"><i class='fa fa-gears' title="<?php echo __('Setup');?>" ></i><?php echo " ". __('Setup');?></a></span></li>
			</ul>             

        	</div>
      </div>      
        
		<iframe id="iframe1" name="iframe1" class="iframe" src="main.php"  width="100%" scrolling="no" style="overflow-x:hidden; overflow-y:hidden; border:0px solid white; overflow:hidden;"></iframe>          	
</div>

	<!-- /.site-holder -->
 	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
 	<!-- Include all compiled plugins (below), or include individual files as needed -->
	<script src="js/jquery-ui-1.10.2.custom.min.js"></script>
	<script src="js/bootstrap.min.js"></script>                    
	<script src="js/jquery.jclock.js"></script>

 	<!-- Remove below two lines in production
 	<script src="js/theme-options.js"></script>       
 	<script src="js/core.js"></script>  --> 
</body>
</html>
