/*

# Calculus

## 1 minute intuition (Goal)

Summarize the topic

### Read (Steps to take)

* Reading 1
* Reading 2
* Reading 3

### Checklist (Steps to take)

* Question 1
* Question 2
* Question 3

### Checklist: Learn more (type 3)  [this gets class "checklist", before the :]

 * Item
 * Item
 * Item

#### Sidebar aside

Aha: 
    * Diagram:
    * Analogy:
    * Metaphors
 
FAQ:
 * Question
    * Answer
 * Question
    * Answer

# Title

### Reading

Feedback:

*/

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
                
        var tagClasses = {
            H1: "medium-12 wiki-h1 columns",
            H2: "medium-12  wiki-h2 columns",
            H3: "medium-12  wiki-h3 columns",
            H4: "medium-6  wiki-h4 columns",
            H5: "medium-4  wiki-h5 columns"
        }
        
        // console.log(this.tagName);
        
        if (this.tagName === undefined) {
            return;
        }
        
        if (in_tag && this.tagName[0] == "H"){
            output += closeTag();  
        }
        
        if (this.tagName[0] == "H") {
            in_tag = this.tagName;
           
            var classes = tagClasses[this.tagName];
           
            var title = this.innerText;
            var type = title.split(/[: ]/)[0].toLowerCase();
            classes += " section-" + type; 
            
            output += '<div class="' + classes + '">';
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

    
    /*
    setTimeout(function(){ 
        $el.packery({
            itemSelector: '.item',
            gutter: 0
        });
    }, 100);
    */
});