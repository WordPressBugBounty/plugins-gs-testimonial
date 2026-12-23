/**
 * Solid Testimonials: native Divi 5 module (Visual Builder).
 *
 * Plain script, no build step. It uses the globals Divi 5 exposes in the
 * builder's app window instead of the @divi/* packages.
 */
( function() {
    'use strict';

    var divi   = window.divi || {};
    var vendor = window.vendor || {};
    var React  = vendor.React || window.React;
    var hooks  = vendor.wp && vendor.wp.hooks;
    var data   = window.GstmDivi5Data;

    if ( ! React || ! hooks || ! data || ! divi.moduleLibrary || ! divi.module || ! divi.rest ) return;

    var el     = React.createElement;
    var module = divi.module;

    function parse( json, fallback ) {
        try {
            return JSON.parse( json );
        } catch ( e ) {
            return fallback;
        }
    }

    var metadata          = parse( data.metadata, null );
    var defaultAttrs      = parse( data.defaultAttrs, {} );
    var conversionOutline = parse( data.conversionOutline, undefined );
    var shortcodes        = parse( data.shortcodes, {} );
    var defaultShortcode  = data.defaultShortcode || '';

    if ( ! metadata ) return;

    // The shortcode list is only known at runtime, so fill the select's options here.
    metadata.attributes.testimonial.settings.advanced.shortcode.item.component.props.options = shortcodes;

    function shortcodeAttr( value ) {
        return { advanced: { shortcode: { desktop: { value: String( value ) } } } };
    }

    function getShortcodeId( attrs ) {
        var value = attrs && attrs.testimonial && attrs.testimonial.advanced && attrs.testimonial.advanced.shortcode;
        value = value && value.desktop && value.desktop.value;
        return value || defaultShortcode;
    }

    function moduleClassnames( args ) {
        var attrs = args.attrs || {};
        var text  = attrs.module && attrs.module.advanced && attrs.module.advanced.text;

        args.classnamesInstance.add( module.textOptionsClassnames( text ) );
        args.classnamesInstance.add( module.elementClassnames( {
            attrs: ( attrs.module && attrs.module.decoration ) || {},
            breakpoint: args.breakpoint,
            state: args.state
        } ) );
    }

    function ModuleScriptData( props ) {
        return el( React.Fragment, null, props.elements.scriptData( { attrName: 'module' } ) );
    }

    function ModuleStyles( props ) {
        var attrs = props.attrs || {};

        return el(
            module.StyleContainer,
            { mode: props.mode, state: props.state, noStyleTag: props.noStyleTag },
            props.elements.style( {
                attrName: 'module',
                styleProps: {
                    disabledOn: {
                        disabledModuleVisibility: props.settings && props.settings.disabledModuleVisibility
                    },
                    advancedStyles: [ {
                        componentName: 'divi/text',
                        props: { attr: attrs.module && attrs.module.advanced && attrs.module.advanced.text }
                    } ]
                }
            } ),
            el( module.CssStyle, { selector: props.orderClass, attr: attrs.css } )
        );
    }

    // Let the plugin's public script initialise sliders and other layouts in the new markup.
    function reprocessScripts() {
        var count = 0;
        var timer = setInterval( function() {
            if ( window.jQuery ) window.jQuery( window ).trigger( 'gstm:scripts:reprocess' );
            if ( ++count > 10 ) clearInterval( timer );
        }, 150 );
        return function() {
            clearInterval( timer );
        };
    }

    function Edit( props ) {
        var shortcodeId = getShortcodeId( props.attrs );
        var request     = divi.rest.useFetch( { html: '' } );
        var html        = ( request.response && request.response.html ) || '';

        React.useEffect( function() {
            if ( ! shortcodeId ) return;
            request.fetch( {
                method: 'GET',
                restRoute: data.restRoute,
                data: { shortcode: shortcodeId }
            } ).catch( function( error ) {
                if ( error && error.name !== 'AbortError' ) console.error( 'Solid Testimonials:', error );
            } );
        }, [ shortcodeId ] );

        React.useEffect( function() {
            if ( html ) return reprocessScripts();
        }, [ html ] );

        var content;

        if ( ! shortcodeId ) {
            content = el( 'p', { className: 'gstm-divi5-module__notice' }, 'Create a Solid Testimonials shortcode first.' );
        } else if ( ! html && request.isLoading ) {
            content = el( 'p', { className: 'gstm-divi5-module__notice' }, 'Loading testimonials…' );
        } else {
            content = el( 'div', { className: 'gstm-divi5-module__inner', dangerouslySetInnerHTML: { __html: html } } );
        }

        return el(
            module.ModuleContainer,
            {
                attrs: props.attrs,
                elements: props.elements,
                id: props.id,
                name: props.name,
                isFirst: props.isFirst,
                isLast: props.isLast,
                isLooped: props.isLooped,
                loopIndex: props.loopIndex,
                stylesComponent: ModuleStyles,
                classnamesFunction: moduleClassnames,
                scriptDataComponent: ModuleScriptData
            },
            props.elements.styleComponents( { attrName: 'module' } ),
            content
        );
    }

    var definition = {
        defaultAttrs: defaultAttrs,
        defaultPrintedStyleAttrs: {},
        placeholderContent: defaultShortcode ? { testimonial: shortcodeAttr( defaultShortcode ) } : {},
        renderers: { edit: Edit },
        callbacks: { content: { elements: divi.moduleUtils && divi.moduleUtils.elementsCallbacks } }
    };

    if ( conversionOutline ) definition.conversionOutline = conversionOutline;

    function register() {
        divi.moduleLibrary.registerModule( metadata, definition );
    }

    var hookName = 'divi.moduleLibrary.registerModuleLibraryStore.after';

    if ( hooks.didAction && hooks.didAction( hookName ) ) {
        register();
    } else {
        hooks.addAction( hookName, 'gstm/testimonials', register );
    }

} )();
