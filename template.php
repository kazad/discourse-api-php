<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">


    <link href='http://fonts.googleapis.com/css?family=Lato:300,400,300italic,700italic|PT+Serif:400,700,400italic' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/foundation/5.5.2/css/foundation.min.css" type="text/css" />
	<link rel="stylesheet" href="wiki.css"> 

	<style>
	a.meta {
		float: right;
	}
	</style>

	<script type="text/x-mathjax-config">MathJax.Hub.Config({
		tex2jax:{
			inlineMath:[['$$$','$$$'], ['$', '$']],
		}
	});</script>
	<script src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
	<script src="showdown.js"></script>

	<?php if (!$IS_HOME) { ?>
		<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script> 
		<script src="packery.pkgd.min.js"></script>
	    <script src="wiki.js?t=1"></script>
	<? } php; ?>
	</head>
	<body>
		<div id="header">
			<div id="logo">
				<a href="http://betterexplained.com">
					<img src="http://betterexplained.com/wp-content/uploads/icons/bex.logo.new.png" height="50" width="246">
				</a> Wiki
			</div>
			<div id="legend">
				Collect and share the <b>Aha! moments</b> that made an idea click.
			</div>
		</div>

		<div class="large-12 columns">
			<div class="row title">
				<h1><a href="/wiki">Wiki : </a><?php echo $TITLE; ?> <a class="meta" href="<?php echo $EDIT_URL; ?>">Talk</a></h1>
			</div>

			<div class="row content wiki-content">
				<?php echo $CONTENT; ?>
			</div>
		</div>

		<footer id="footer" class="row site-footer" role="contentinfo">
			<div class="large-12 columns">
				<hr>
				<div class="row">
					<div class="small-8 columns">
						<p>"If you can't explain it simply, you don't understand it well enough." -Einstein</p>
					</div>
					<div class="small-4 columns">
						<ul class="inline-list right">
							<li>
								<a href="http://creativecommons.org/licenses/by-sa/3.0/us/">CC-BY-SA</a>
							</li>
							<li>
								<a href="/privacy/">Privacy</a>
							</li>
							<li>
								<a href="/contact/">Contact</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</body>

<!-- Clicky -->
<script type="text/javascript">
var clicky_site_ids = clicky_site_ids || [];
clicky_site_ids.push(66459318);
(function() {
  var s = document.createElement('script');
  s.type = 'text/javascript';
  s.async = true;
  s.src = '//static.getclicky.com/js';
  ( document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0] ).appendChild( s );
})();
</script>
<!-- end clicky -->

</html>
