// renders all states
function wikiPreview(html) {
    
    var html_transformed = '';
    var in_tag = null;
    
    function closeTag() {
        if (in_tag) {
            in_tag = null;
            return "</div>";   
        }
    }
    
    $(html).each(function(){
        var output = "";
         
        // console.log(this.tagName);
        
        if (this.tagName === undefined) {
            return;
        }
        
        if (in_tag && this.tagName[0] == "H"){
            output += closeTag();  
        }
                                                        
        if (this.tagName == "H1") {
            in_tag = this.tagName;
            output += '<div class="medium-12 columns item wiki-h1">';
        }

        if (this.tagName == "H2") {                            
            in_tag = this.tagName;
            output += '<div class="medium-6 columns item wiki-h2">';
        }

        if (this.tagName == "H3") {                            
            in_tag = this.tagName;
            output += '<div class="medium-4 columns item wiki-h3">';
        }

        if (this.tagName == "H4") {                            
            in_tag = this.tagName;
            output += '<div class="medium-3 columns item wiki-h4">';
        }
        
        output += $(this)[0].outerHTML;
        html_transformed += output;
    });
    
    html_transformed += closeTag();
                      
    return html_transformed;
}

$(function(){
    var $el = $('.wiki-content');
    var html = $el.html();
    var html_transformed = wikiPreview(html);
    $el.html(html_transformed);

    // Update YouTube links

    setTimeout(function(){ 
        $el.packery({
            itemSelector: '.item',
            gutter: 0
        });
    }, 100);
});