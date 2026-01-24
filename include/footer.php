<script>
function myFunction() {
  var checkBox = document.getElementById("myCheck");
  var text = document.getElementById("text");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
</script>
<script>
    $(document).ready(function () {
        $('#dataTables-example').dataTable();
    });
</script>
<script type="text/javascript">
	$(document).ready(function(e) {
       $("#news_type").change(function(){
      
       var type=$("#news_type").val();
          
          if(type=="article")
          {
             
             $("#news_article_display").show();
             $("#news_video_display").hide();
          }
          else
          {   
                 
            $("#news_article_display").hide();               
            $("#news_video_display").show();

          }    
          
     	});
    });
</script>

<script src="assets/jasny/js/bootstrap-fileupload.js"></script>
<script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
<script src="assets/jquery.fancybox-1.3.4/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<script src="assets/jquery.fancybox-1.3.4/fancybox/jquery.fancybox-1.3.4.js"></script>
<script src="assets/js/image_gallery.js"></script>
<script src="assets/js/script.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Initialize Select2 on ALL select elements with search functionality
    $(document).ready(function() {
        // Function to initialize Select2 on ALL dropdowns
        function initSelect2() {
            // Initialize on ALL select elements with form-control class (database dropdowns)
            $('select.form-control').each(function() {
                var $select = $(this);
                
                // Destroy existing Select2 if it exists
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }
                
                // Initialize Select2 with search enabled
                $select.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    placeholder: function() {
                        var placeholder = $select.find('option[value=""]').text();
                        return placeholder || 'Select an option';
                    },
                    allowClear: true,
                    minimumResultsForSearch: 0, // Always show search box
                    language: {
                        noResults: function() {
                            return "No results found";
                        },
                        searching: function() {
                            return "Searching...";
                        }
                    }
                });
            });
            
            // Also initialize selects with select2-search class
            $('select.select2-search').each(function() {
                var $select = $(this);
                
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }
                
                $select.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    placeholder: function() {
                        var placeholder = $select.find('option[value=""]').text();
                        return placeholder || 'Select an option';
                    },
                    allowClear: true,
                    minimumResultsForSearch: 0
                });
            });
        }
        
        // Initialize on page load
        initSelect2();
        
        // Re-initialize after AJAX or dynamic content loads
        $(document).ajaxComplete(function() {
            setTimeout(initSelect2, 100);
        });
        
        // Also initialize after a short delay to catch any late-loading elements
        setTimeout(function() {
            initSelect2();
        }, 500);
        
        // Re-initialize when new selects are added dynamically
        var observer = new MutationObserver(function(mutations) {
            var shouldReinit = false;
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    $(mutation.addedNodes).find('select.form-control, select.select2-search').each(function() {
                        if (!$(this).hasClass('select2-hidden-accessible')) {
                            shouldReinit = true;
                        }
                    });
                }
            });
            if (shouldReinit) {
                setTimeout(initSelect2, 100);
            }
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    });
</script>