<html>
<head>
	<link rel='stylesheet' id='open-sans-css' href='//fonts.googleapis.com/css?family=Open+Sans%3A300italic%2C400italic%2C600italic%2C300%2C400%2C600&#038;subset=latin%2Clatin-ext&#038;ver=3.9.1' type='text/css' media='all'/>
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

			<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script> 
		<script src="packery.pkgd.min.js"></script>
	    <script src="wiki.js?t=1"></script>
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
				<h1><a href="/wiki">Wiki : </a>Matrices <a class="meta" href="http://aha.betterexplained.com/t/matrices">Talk</a></h1>
			</div>

			<div class="row content wiki-content">
				<p>Hi Steve!</p>

<p>Thanks for the note. Coincidentally, <br>I've been running through quaternions lately (I'd like to understand <br>them -- there seems to be a lot of confusion in the 3d graphics world, <br>where many programs expect them as input -- then expand out to Clifford <br>algebra.)</p>

<p>Oh wow, I just ran through your example <br>(literally holding out my hand in front of me) and things started <br>clicking. The key intuition I'm seeing (remembering!) is that in a <br>matrix, each element of the new vector can be influenced by ANY of the <br>dimensions of the matrix.</p>

<p>So, the y dimensions can nudge you forward in the x direction (at some rate, or a partial rate) if it desires. The identity matrix is saying you are only impacted by the "proper" dimension at a 1:1 rate (so [x,y,z] goes in and [x, y, z] comes out).</p>

<p>-Kalid</p>

<p>On Tue, Dec 2, 2014 at 2:41 PM, Steven Lehar <a href="mailto:slehar@gmail.com">slehar@gmail.com</a> wrote:<br>Hi Kalid,<br>Just a short note on an insight I had relating matrix and Clifford Algebra.<br>Imagine<br> a 3x3 matrix, now just re-arrange the terms into a 3-D structure <br>instead of 2. Hold out thumb, index, and middle fingers of your left <br>hand, as x,y,z vectors. These three values are the "main diagonal" of <br>the matrix. If all three are length 1, then its the identity matrix, it <br>changes nothing. Imagine a cloud of (x,y,z) points around your hand, the<br> matrix would leave them where they are.<br>If<br> you imagine your thumb, the x value, of length 2.0, this would shift <br>all of the points parallel to the x axis away from the origin, <br>"stretching" the cloud of points in the x direction only.<br>Now<br> for the off-diagonal terms, imagine a little vector from the tip of <br>your thumb parallel to your index finger, this represents the cross-term<br> how much a point is shifted in the Y direction based on its X <br>coordinate. If the cross term non-zero positive, then all points in the <br>cloud would be shifted right-and-up to the right of the origin, and <br>left-and-down to the left of the origin, by an amount proportional to <br>their x component.<br>Conversely,<br> a little vector at the tip of your index finger (Y axis) parallel to <br>your thumb (X axis), that represents how much points are shifted towards<br> the x direction based on their Y component value.<br>And likewise for all the other directions.<br>The<br> point is that by expressing the matrix as a 3-D spatial structure, its <br>operations become much more intuitive. You can visualize the matrix <br>operations as spatial transformations by a spatial structure, and <br>Clifford Algebra reveals all of algebra to be a branch of geometry.<br>Paul Falstad's matrix simulation is very helpful for intuition.<br><a href="http://www.falstad.com/matrix/" class="onebox" target="_blank">http://www.falstad.com/matrix/</a></p>

<p>  Steve</p>			</div>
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
								<a href="/about/">About</a>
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
