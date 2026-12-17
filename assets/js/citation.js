/**
 * Citation box: choose a style, copy it, export it.
 *
 * The box is complete without this script: the first style shows and the
 * others stay hidden. The script adds the style picker, the copy button and
 * the six file exports. Exports are built here, in the browser, from the data
 * the box carries; nothing is sent anywhere.
 */
( function () {
	'use strict';

	var EXTENSIONS = { bibtex: 'bib', ris: 'ris', endnote: 'enw', 'csl-json': 'json', cff: 'cff', 'dublin-core': 'xml' };

	function xml( text ) {
		return String( text ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}

	function quote( text ) {
		return String( text ).replace( /\\/g, '\\\\' ).replace( /"/g, '\\"' );
	}

	function buildExport( format, d ) {
		var key = ( d.site.replace( /[^a-zA-Z0-9]/g, '' ) || 'cite' ) + d.year;
		var out = { text: '', mime: 'text/plain;charset=utf-8' };
		if ( 'bibtex' === format ) {
			out.text = '@misc{' + key + ',\n  title={' + d.title + '},\n  author={' + d.author + '},\n  howpublished={' + d.site + '},\n  year={' + d.year + '},\n  url={' + d.url + '}\n}';
		} else if ( 'ris' === format ) {
			out.text = 'TY  - ELEC\nTI  - ' + d.title + '\nAU  - ' + d.author + '\nT2  - ' + d.site + '\nPY  - ' + d.year + '\nUR  - ' + d.url + '\nER  -';
		} else if ( 'endnote' === format ) {
			out.text = '%0 Web Page\n%T ' + d.title + '\n%A ' + d.author + '\n%J ' + d.site + '\n%D ' + d.year + '\n%U ' + d.url;
		} else if ( 'csl-json' === format ) {
			var now = new Date();
			out.text = JSON.stringify( [ {
				type: 'webpage',
				id: key,
				title: d.title,
				author: [ { literal: d.author } ],
				'container-title': d.site,
				URL: d.url,
				issued: { 'date-parts': [ [ parseInt( d.year, 10 ) ] ] },
				accessed: { 'date-parts': [ [ now.getFullYear(), now.getMonth() + 1, now.getDate() ] ] },
				language: d.language || 'en'
			} ], null, 2 );
			out.mime = 'application/json;charset=utf-8';
		} else if ( 'cff' === format ) {
			out.text = 'cff-version: 1.2.0\nmessage: "If you use this work, please cite it as below."\ntitle: "' + quote( d.title ) + '"\nauthors:\n  - name: "' + quote( d.author ) + '"\ndate-released: ' + d.iso + '\nurl: "' + quote( d.url ) + '"\ntype: article\n';
		} else if ( 'dublin-core' === format ) {
			out.text = '<?xml version="1.0" encoding="UTF-8"?>\n<metadata xmlns:dc="http://purl.org/dc/elements/1.1/">\n  <dc:title>' + xml( d.title ) + '</dc:title>\n  <dc:creator>' + xml( d.author ) + '</dc:creator>\n  <dc:publisher>' + xml( d.site ) + '</dc:publisher>\n  <dc:date>' + d.iso + '</dc:date>\n  <dc:identifier>' + xml( d.url ) + '</dc:identifier>\n  <dc:type>Text</dc:type>\n  <dc:format>text/html</dc:format>\n  <dc:language>' + xml( d.language || 'en' ) + '</dc:language>\n</metadata>\n';
			out.mime = 'application/xml;charset=utf-8';
		}
		return out;
	}

	function download( format, data ) {
		var file = buildExport( format, data );
		var blob = new Blob( [ file.text ], { type: file.mime } );
		var url = window.URL.createObjectURL( blob );
		var a = document.createElement( 'a' );
		a.href = url;
		a.download = 'citation.' + ( EXTENSIONS[ format ] || 'txt' );
		document.body.appendChild( a );
		a.click();
		document.body.removeChild( a );
		window.URL.revokeObjectURL( url );
	}

	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve, reject ) {
			var area = document.createElement( 'textarea' );
			area.value = text;
			area.setAttribute( 'readonly', '' );
			area.style.position = 'fixed';
			area.style.opacity = '0';
			document.body.appendChild( area );
			area.select();
			try {
				document.execCommand( 'copy' );
				resolve();
			} catch ( e ) {
				reject( e );
			}
			document.body.removeChild( area );
		} );
	}

	function init( box ) {
		var data;
		try {
			data = JSON.parse( box.getAttribute( 'data-murtadd-citation' ) || '{}' );
		} catch ( e ) {
			return;
		}
		var picker = box.querySelector( '[data-murtadd-cite-style]' );
		var texts = box.querySelectorAll( '[data-format]' );
		var status = box.querySelector( '[data-murtadd-cite-status]' );
		var shown = null;

		function show( id ) {
			Array.prototype.forEach.call( texts, function ( node ) {
				var on = node.getAttribute( 'data-format' ) === id;
				node.hidden = ! on;
				if ( on ) {
					shown = node;
				}
			} );
		}

		if ( picker ) {
			picker.hidden = false;
			picker.addEventListener( 'change', function () {
				show( picker.value );
			} );
			show( picker.value );
		}

		var copy = box.querySelector( '[data-murtadd-cite-copy]' );
		if ( copy ) {
			copy.hidden = false;
			copy.addEventListener( 'click', function () {
				var node = shown || texts[ 0 ];
				if ( ! node ) {
					return;
				}
				copyText( node.textContent.trim() ).then( function () {
					if ( status ) {
						status.textContent = copy.getAttribute( 'data-done' ) || '';
					}
				} );
			} );
		}

		Array.prototype.forEach.call( box.querySelectorAll( '[data-murtadd-cite-export]' ), function ( button ) {
			button.hidden = false;
			button.addEventListener( 'click', function () {
				download( button.getAttribute( 'data-murtadd-cite-export' ), data );
			} );
		} );
	}

	Array.prototype.forEach.call( document.querySelectorAll( '[data-murtadd-citation]' ), init );
}() );
