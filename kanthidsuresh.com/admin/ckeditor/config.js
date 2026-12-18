/**
 * @license Copyright (c) 2003-2013, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.html or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';


   // Define the toolbar buttons you want to have available
  config.extraPlugins = 'abbr';
  config.allowedContent = true;
  config.extraAllowedContent = '*(*)';
  config.extraAllowedContent = '*[id]';
  config.extraAllowedContent = 'span;ul;li;table;td;style;*[id];*(*);*{*}';
  config.protectedSource.push(/<i[^>]*><\/i>/g);
    config.height = 400; 
  CKEDITOR.dtd.$removeEmpty.i = 0;
};
