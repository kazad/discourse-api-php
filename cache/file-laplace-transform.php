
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
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script> 
    <script src="showdown.js"></script>
    <script src="packery.pkgd.min.js"></script>
    <script src="wiki.js?t=1"></script>

</head>
<body>
<div class="content wiki-content">
<h1><a href='./'>wiki</a> : Laplace Transform<a href='http://aha.betterexplained.com/t/laplace-transform' class='meta'>edit/discuss</a></h1><h2>Key Intuition</h2>

<ul>
<li>The Fourier Transform breaks signals into a series of <em>circular components</em>
</li>
<li>The Laplace Transform breaks signals into a series of <em>spiral components</em>
</li>
</ul>

<h2>The equation</h2>

<p>$$ F(s) = \int_0^\infty f(t) e^{-st}\,dt $$</p>

<p>Here, s is really the complex number $s = a + bi$ , so we have</p>

<p>$$e^{-st} = e^{-(a+bi)t} = e^{-at} \cdot e^{-bit}$$</p>

<p>where $e^{bit}$ is a pure rotation (from Euler's formula) and  $e^{-at}$ is a diminishing exponential "envelope" that changes the radius. The combination of rotation + changing radius = spiral. The integral above is doing a continuous dot product onto the spiral to measure its strength.</p>

<h2>Applications</h2>

<ul><li>The Laplace transform includes a decay factor (negative exponential growth) so is better for real-world engineering, where signals decay. The Fourier Transform has no decay factor and is better for beats in audio signals, etc. (assumed to repeat forever).</li></ul>

<hr>

<p>Other good resources:</p>

<p><a href="http://bit.ly/kQblzh">http://bit.ly/kQblzh</a> (good PDF) <a href="http://bit.ly/mABpSl">http://bit.ly/mABpSl</a> (discussion) <a href="http://bit.ly/mUfozO">http://bit.ly/mUfozO</a> (great vid)</p>

<p><a href="http://ocw.mit.edu/courses/mathematics/18-03-differential-equations-spring-2010/video-lectures/lecture-19-introduction-to-the-laplace-transform/" class="onebox" target="_blank">http://ocw.mit.edu/courses/mathematics/18-03-differential-equations-spring-2010/video-lectures/lecture-19-introduction-to-the-laplace-transform/</a></p>

<p>LaPlace transform but see it as a generalization of the Fourier Transform.</p>

<p>The Fourier transform sees any signal as a sum of cycles or circular paths (see the recent article on the homepage).</p>

<p>The LaPlace transform sees any signal as the sum of spirals, or circles that are growing /shrinking by some factor.</p>

<p>The exponent (s) represents the rate of growth/shrinking in the real part, and the rate of rotation in the imaginary part. When s is purely imaginary, we have no growth or shrinking, and are left with the Fourier transform.</p>

<p>More notes here:</p>

<p><a href="//aha.betterexplained.com/posts/77/the-laplace-transform-breaks-any-signal-into-decaying-exponential-func" class="onebox" target="_blank">http://aha.betterexplained.com/posts/77/the-laplace-transform-breaks-any-signal-into-decaying-exponential-func</a></p>

<p>(Quick preview: if the Fourier Transform expresses a signal with circular ingredients, the LaPlace Transform expresses a signal with spiral ingredients. A spiral has both a decay factor and rotation speed, which requires a complex number to represent [the real part, typically negative, is the decay factor, imaginary part is the rotation speed]. So, it's just another smoothie, but with more complex ingredients.)</p>

<p>To learn:</p>

<ul>
<li>Pole diagrams - <a href="http://ocw.mit.edu/courses/mathematics/18-03-differential-equations-spring-2010/readings/supp_notes/MIT18_03S10_chapter_22.pdf">http://ocw.mit.edu/courses/mathematics/18-03-differential-equations-spring-2010/readings/supp_notes/MIT18_03S10_chapter_22.pdf</a>
</li>
<li>When we do pole/zero diagrams, we are making a 2d plot with a real magnitude (even though the LaPlace transform is actually complex-valued). But we get a surface which might give us an idea of the behavior:</li>
</ul>

<p><img src="//aha.betterexplained.com/uploads/default/110/93c851e6e4378d26.png" width="614" height="382"> from <a href="https://www.youtube.com/watch?v=cQdIVwKqj2M">https://www.youtube.com/watch?v=cQdIVwKqj2M</a></p>

<p>Question: is a zero/pole diagram enough to specify an entire surface?</p>

<hr>

<p>Notes from an email reply:</p>

<p>The LaPlace transform takes a signal and represents it as a complex surface:</p>

<p>Inline image 1</p>

<p>This representation is actually overspecified, in that it contains <em>way</em> more information than the original. For example, imagine I give you a data point like the number 5. I could do a 1:1 transformation and convert it to binary (101), which is like the Fourier Transform [just enough info to recreate the original signal].</p>

<p>I could go crazy and try to represent the number 5 in every base (unary: 11111, binary: 101, ternary: 12, base4: 11, base5: 10, base6: 05, base7: 05). But instead of giving you the value at every base, I'll give you a function where you plug in the base and I'll return the result. (So if you plug in 1, for base 1, it returns 11111. Plug in 2, get 101).</p>

<p>The LaPlace transform is like that: it's an overdetermined function that can recreate the original signal. Why do we use it? There might be properties about the way this function behaves (where it spikes off to infinity or hits zero) that gives information about the input we're trying to model. Basically, the presence of poles/zeros in this "super function" might tell us how the number 5 behaves. (That it's odd, that it's less than a certain amount, etc.)</p>

<p>I found a good video: <a href="https://www.youtube.com/watch?v=cQdIVwKqj2M">https://www.youtube.com/watch?v=cQdIVwKqj2M</a> [2 parts] and it seems that's the gist: based on the poles/zeros of the LaPlace transform, you can make guesses about the properties of the input signal [that it must have a step function, that it has 2 decaying exponentials, etc].</p><!-- 
<h2>Goals</h2>
<ul>
<li>Work together and discuss a topic</li>
<li>Find analogies, diagrams, examples, plain-english descriptions, and technical details</li>
<li>Distill findings into an article</li>
</ul>

<h2>Todo</h2>
<ul>
<li>Integrate a front-end editor</li>
<li>Allow homepage to be an article slug (contents)</li>
<li><strike>Cache output for 1 hour</strike></li>
<li>Automatically rebuild cache after wiki topic edited</li>
</ul>

-->

</div>

</body>
</html>
