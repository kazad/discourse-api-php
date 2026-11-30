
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
<h1><a href='./'>wiki</a> : Cross Product<a href='http://aha.betterexplained.com/t/cross-product' class='meta'>edit/discuss</a></h1><p><strong>Article published: <a href="http://betterexplained.com/articles/cross-product/">http://betterexplained.com/articles/cross-product/</a></strong></p>

<hr>

<p>Email reply:</p>

<p>Great question. I think the primary question is to ask, "When we have a force A, acting on a radius B, what is the resulting torque?"</p>

<p>We get |A| * |B| * sin(theta). [In my head, I see sine as a percentage -- it shows what percent of the force will be applied, and ranges from 0% to 100%).</p>

<p>Ok. Now, how about the direction? Well, strictly speaking, we don't need to create a direction vector, we could just leave the result as a scalar. But, if we want to pick a direction, what should we choose?</p>

<p>We could choose either A or B to be the primary direction, but why favor one over the other? (Is the force always the first term? What if we want B x A instead? How much should change in the result?)</p>

<p>A more generic description may be to have the axis of rotation be the result, and we can determine that we are spinning about this axis clockwise or counter-clockwise. This ends up being a mathematical convenience, but it seems the axis is a more neutral choice to describe the interaction.</p>

<hr>

<p>We have cosine as a similarity measure<br>We have sine as a dis-similarity measure</p>

<p>What things in nature get <em>better</em> the more perpendicular they are? Twists, turns, spanning area, etc. General idea is "the more they move in their own direction, without overlap, the better we do."</p>

<p>Two people working without getting in each other's way. Find some scenario where being "across" is helpful (vs. being parallel).</p>

<p>We can define the cross-product as being the perpendicular vector, sure, but want to see <em>why</em> that calculation results in a perpendicular vector.</p>

<ul>
<li><p>Intuition for why it's not commutative [besides the calculation saying so... but it's inverse, which is fine. We have a first, then second ordering. This goes positive or negative but the magnitude is the same.]</p></li>
<li><p>Intuition for why the cross product only works in 3d (and 7d)?</p></li>
<li><p>Ask: what setup are we trying to represent with a cross product?</p></li>
</ul>

<p>To read: <a href="http://behindtheguesses.blogspot.com/2009/04/dot-and-cross-products.html">http://behindtheguesses.blogspot.com/2009/04/dot-and-cross-products.html</a></p>

<p>Idea: derive the cross product from intersecting planes.</p>

<p>Do the cross product thing and write it out...</p>

<ul>
<li>xyz (x cross y = z)... Going forward is positive, going backward is negative</li>
<li>Make the diagram and you can find the cross pretty easily.</li>
</ul>

<p>Here's the key intuition: our vectors are a combination of components. If we make something perpendicular to the components, it will be perpendicular to the WHOLE. Neat.</p>

<p>1) Figure out easy ways to compute the perpendicular vector (each pair of components is voting on what is needed to make a vector perpendicular... or put another way, the perpendicular amount can be split to "cancel" each pair of components</p>

<p>2) See how it's satisfying two properties at once: one, the area of the parallelogram, and two, automatically becomes perpendicular. Neat. [Group theory on why this only works in R3 and R7?]</p>

<p><a href="http://math.oregonstate.edu/bridge/papers/dot+cross.pdf" class="onebox" target="_blank">http://math.oregonstate.edu/bridge/papers/dot+cross.pdf</a></p>

<p>Core ideas:</p>

<ul>
<li>How many ways can two vectors be combined?</li>
<li>Are there advantages to one way or another?</li>
</ul>

<p>How can we combine vectors: what happens when they are multiplied?</p>

<ul>
<li>Do they help or hurt each other when they are aligned? Fundamental question.</li>
<li>When spanning area, we want them perpendicular. When pushing together, we want them aligned.</li>
<li>Point of cross product (and dot product) is to label all the types of interaction two vectors can have.</li>
</ul>

<p>Don't see a mess of symbols... SEE what's happening. We are getting a normal to each plane defined by the various vectors. We are moving that normal in a way that it's always perpendicular to the various influences. Or rather, we imagine the two vectors being in their own plane (on the ground) and we are rotating into it. Hrm.</p>

<p>Good tutorial, also discusses quaternions: <a href="http://meatfighter.com/juggler/">http://meatfighter.com/juggler/</a></p>

<p>Key is just seeing the possible interactions and realizing we want to account for them all.</p>

<ul>
<li>Interactions between same components: dot product</li>
<li>Interactions between <em>different</em> components: cross product</li>
</ul>

<p>$$\text{All interactions between } (a, b, c)  \text{ and } (x, y, z) = \frac{1}{2}(\vec{a} \cdot \vec{b}) (\vec{a} + \vec{b})  + \vec{a} \times \vec{b} $$</p>

<p>Oh... the average "vector" times the dot product. Got it. Or, they each get one half the 'interaction effect".</p>

<p>Cross product interpretations:</p>

<ul><li>Area swept out (or volume swept out) by following these vectors. It's oriented though, so sweeping in a different direction matters.</li></ul>

<p>Some scenarios work by having vectors in the same direction (projection). Some scenarios work by having vectors in perpendicular directions (computing volume of a prism). The cross product IS NOT the volume... it's a computation that can calculate volume. Multiplication is NOT the "area". It's just a calculation that makes that easy.</p>

<p>Asking for the meaning of a cross product is like asking the meaning of a square root. We can visualize some scenarios where it's useful, but it's a computation. Use it or don't. In some scenarios, that computation is how things behave: they work better when things are perpendicular.</p>

<ul>
<li>Track all possible interactions</li>
<li>Dot product: interaction between similar elements</li>
<li>Cross product: interaction between different elements</li>
</ul>

<p>Some scenarios, we want to track the interaction between similar elements (two vectors, how closely aligned are they? how similar these vectors?). Other scenarios, we need to track interaction between different elements: sweeping out area/volume. Putting force on a bar (torque). Etc. Have examples of this.</p>

<hr>

<p>Q: Why is cross product perpendicular? Well, we could just leave it as an amount. But, if we put a perpendicular vector (why?) we can represent the plane of the area. But need a PROOF it's perpendicular... that the dot product is zero.</p>

<p>Ah!!! Maybe that's why it's perpendicular... it has ALL the components which are not aligned. It <em>must</em> be perpendicular because all the "components in common" are not used!</p>

<p>ONLY the components which are not in common are used. Got it!!!</p>

<p>Proof orthogonal to factors: <a href="https://proofwiki.org/wiki/Cross_Product_is_Orthogonal_to_Factors">https://proofwiki.org/wiki/Cross_Product_is_Orthogonal_to_Factors</a></p>

<p>Cross product in 2 dimensions (for complex numbers): <a href="https://proofwiki.org/wiki/Definition:Vector_Cross_Product">https://proofwiki.org/wiki/Definition:Vector_Cross_Product</a></p>

<p>Get intuition for lagrange's formula: <a href="https://proofwiki.org/wiki/Lagrange%27s_Formula">https://proofwiki.org/wiki/Lagrange%27s_Formula</a></p>

<p>Intuition: We want to combine two vectors, and track:<br> * their similarities: dot product<br> * their differences: cross product</p>

<p>Similarity: some number which is a % that A is similar to B (use either, scale it up)<br>Differences: get a new vector which is DIFFERENT from the previous two. The differences are <em>represented</em> by a different vector, not a similar one.</p>

<p>$$|a||b|\sin(\theta)$$ just as a way to measure how different they are [compared to the MAX difference] and then, want this pointing in a direction that is different as well.</p>

<p>(Shouldn't differences be represented in a different direction from the inputs?)</p>

<p>"Have all the interactions. The dot product is the interactions between the same elements, the cross product is interactions between different elements."</p>

<p>Dot product: "Let the vectors interact, and measure their similarities".</p>

<p>Cross product: "Let the vectors interact, and measure their differences."</p>

<p>All interactions = similarities + differences = Dot product + Cross product</p>

<p>"Why do we need the cross product" -&gt; "Why do we ever keep track of differences?"</p>

<p>You'll think of a reason!!! Area/Volume is formed by motion in DIFFERENT dimensions. So track these differences and get the total volume formed.</p><!-- 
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
