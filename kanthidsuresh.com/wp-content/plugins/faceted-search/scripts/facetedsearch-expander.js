/** Faceted Search Collapseable Children **/

jQuery.noConflict();  
jQuery(document).ready(function () {
	jQuery("input.facetedsearch_checkbox:checked").parents("ul.facetedsearch1").show();
	jQuery("input.facetedsearch_checkbox:checked").parents("ul.facetedsearch1").parent().children('label').attr('class','facetedsearch_expanded');

});

function facetedsearch_expand(id) {
	if(jQuery("#facetedsearch_toggle_"+id).val() == 1)
	{
		jQuery("#facetedsearch_toggle_"+id).val(0);
		jQuery("#facetedsearch_ul_"+id).hide('fast');
		jQuery("#facetedsearch_label_"+id).attr('class','facetedsearch_collapsed');
	}
	else
	{
		jQuery("#facetedsearch_toggle_"+id).val(1);
		jQuery("#facetedsearch_ul_"+id).show('fast');
		jQuery("#facetedsearch_label_"+id).attr('class','facetedsearch_expanded');
	}
}