<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
    <!DOCTYPE html>
    <html>
      <head>
        <title>Bootstrap 101 Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Bootstrap -->
        <link href="<?php echo base_url() ?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet" media="screen">
        <link href="<?php echo base_url() ?>assets/css/bootstrap/bootstrap-responsive.css" rel="stylesheet">
 <style type="text/css">
      body {
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: #FFFFFF;
      }

      .form-signin {
        max-width: 300px;
        padding: 19px 29px 29px;
        margin: 0 auto 20px;
        background-color: #fff;
        border: 1px solid #e5e5e5;
        -webkit-border-radius: 5px;
           -moz-border-radius: 5px;
                border-radius: 5px;
        -webkit-box-shadow: 0 1px 2px rgba(0,0,0,.05);
           -moz-box-shadow: 0 1px 2px rgba(0,0,0,.05);
                box-shadow: 0 1px 2px rgba(0,0,0,.05);
      }
      .form-signin .form-signin-heading,
      .form-signin .checkbox {
        margin-bottom: 10px;
      }
      .form-signin input[type="text"],
      .form-signin input[type="password"] {
        font-size: 16px;
        height: auto;
        margin-bottom: 15px;
        padding: 7px 9px;
      }

    </style>    
      </head>
	<body>
		
    <div class="container">
	<?php 
	$attributes = array('class' => 'form-signin');
	echo form_open('users/login', $attributes); ?>
      	<?php if (validation_errors()) : ?>
      	<div class="alert alert-danger"><?php echo validation_errors(); ?></div>
      	<?php 
      	endif;
      	if ($this->session->flashdata('message')) : ?>
      	<div class="alert alert-danger">
			<?php echo $this->session->flashdata('message'); ?>
		</div>
		<?php endif; ?>
      	<img class="logo-img" src="<?php echo base_url() ?>assets/images/logo.png">
      	<hr />
        <h2 class="form-signin-heading">Log in</h2>
        <input type="text" name="user_name" class="input-block-level" placeholder="User Name">
        <input type="password" name="password" class="input-block-level" placeholder="Password">
        <button class="btn btn-large btn-primary" type="submit">Sign in</button>
      </form>

    </div> <!-- /container -->
 	<script src="<?php echo base_url() ?>assets/js/jquery/jquery-2.1.4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/bootstrap/bootstrap.min.js"></script>
	</body>
</html>