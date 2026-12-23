<?php
namespace GSTM;

/**
 * Native Divi 5 module for Solid Testimonials.
 *
 * Loaded only from the `divi_module_library_modules_dependency_tree` hook, when
 * Divi 5's module library classes are available.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

use ET\Builder\Framework\DependencyManagement\Interfaces\DependencyInterface;
use ET\Builder\Framework\Utility\HTMLUtility;
use ET\Builder\FrontEnd\BlockParser\BlockParserStore;
use ET\Builder\FrontEnd\Module\Style;
use ET\Builder\Packages\Module\Module;
use ET\Builder\Packages\Module\Options\Css\CssStyle;
use ET\Builder\Packages\Module\Options\Element\ElementClassnames;
use ET\Builder\Packages\Module\Options\Text\TextClassnames;
use ET\Builder\Packages\ModuleLibrary\ModuleRegistration;

class Divi5_Module implements DependencyInterface {

    const NAME = 'gstm/testimonials';

    public static function json_folder() {
        return __DIR__ . '/module-json/';
    }

    public function load(): void {
        ModuleRegistration::register_module(
            self::json_folder(),
            [
                'render_callback' => [ self::class, 'render_callback' ],
            ]
        );
    }

    public static function module_classnames( array $args ): void {
        $classnames_instance = $args['classnamesInstance'];
        $attrs               = $args['attrs'];

        $classnames_instance->add( TextClassnames::text_options_classnames( $attrs['module']['advanced']['text'] ?? [] ), true );

        $classnames_instance->add(
            ElementClassnames::classnames(
                [
                    'attrs' => array_merge(
                        $attrs['module']['decoration'] ?? [],
                        [
                            'link' => $attrs['module']['advanced']['link'] ?? [],
                        ]
                    ),
                ]
            )
        );
    }

    public static function module_script_data( array $args ): void {
        $args['elements']->script_data(
            [
                'attrName' => 'module',
            ]
        );
    }

    public static function module_styles( array $args ): void {
        $attrs    = $args['attrs'] ?? [];
        $elements = $args['elements'];
        $settings = $args['settings'] ?? [];

        Style::add(
            [
                'id'            => $args['id'],
                'name'          => $args['name'],
                'orderIndex'    => $args['orderIndex'],
                'storeInstance' => $args['storeInstance'],
                'styles'        => [
                    $elements->style(
                        [
                            'attrName'   => 'module',
                            'styleProps' => [
                                'disabledOn'     => [
                                    'disabledModuleVisibility' => $settings['disabledModuleVisibility'] ?? null,
                                ],
                                'advancedStyles' => [
                                    [
                                        'componentName' => 'divi/text',
                                        'props'         => [
                                            'attr' => $attrs['module']['advanced']['text'] ?? [],
                                        ],
                                    ],
                                ],
                            ],
                        ]
                    ),
                    CssStyle::style(
                        [
                            'selector' => $args['orderClass'],
                            'attr'     => $attrs['css'] ?? [],
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Shortcode id saved on the module, or the first shortcode when none is saved.
     */
    public static function get_shortcode_id( array $attrs ) {
        $shortcode_id = absint( $attrs['testimonial']['advanced']['shortcode']['desktop']['value'] ?? 0 );

        if ( ! $shortcode_id ) {
            $shortcode_id = absint( self::get_default_shortcode_id() );
        }

        return $shortcode_id;
    }

    public static function render_shortcode( $shortcode_id ) {
        $shortcode_id = absint( $shortcode_id );

        if ( ! $shortcode_id ) return '';

        return do_shortcode( sprintf( '[gs_testimonial id="%d"]', $shortcode_id ) );
    }

    public static function render_callback( array $attrs, string $content, \WP_Block $block, $elements ): string {

        $parent = BlockParserStore::get_parent( $block->parsed_block['id'], $block->parsed_block['storeInstance'] );

        return Module::render(
            [
                'orderIndex'          => $block->parsed_block['orderIndex'],
                'storeInstance'       => $block->parsed_block['storeInstance'],
                'attrs'               => $attrs,
                'elements'            => $elements,
                'id'                  => $block->parsed_block['id'],
                'name'                => $block->block_type->name,
                'moduleCategory'      => $block->block_type->category,
                'classnamesFunction'  => [ self::class, 'module_classnames' ],
                'stylesComponent'     => [ self::class, 'module_styles' ],
                'scriptDataComponent' => [ self::class, 'module_script_data' ],
                'parentAttrs'         => $parent->attrs ?? [],
                'parentId'            => $parent->id ?? '',
                'parentName'          => $parent->blockName ?? '',
                'children'            => [
                    $elements->style_components(
                        [
                            'attrName' => 'module',
                        ]
                    ),
                    HTMLUtility::render(
                        [
                            'tag'               => 'div',
                            'attributes'        => [
                                'class' => 'gstm-divi5-module__inner',
                            ],
                            'childrenSanitizer' => 'et_core_esc_previously',
                            'children'          => self::render_shortcode( self::get_shortcode_id( $attrs ) ),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Shortcodes as Divi select options: [ id => [ 'label' => name ] ].
     */
    public static function get_shortcode_options() {
        $options = [];

        foreach ( (array) get_shortcodes() as $shortcode ) {
            $options[ (string) $shortcode['id'] ] = [
                'label' => $shortcode['shortcode_name'],
            ];
        }

        return $options;
    }

    public static function get_default_shortcode_id() {
        $shortcodes = get_shortcodes();

        return ! empty( $shortcodes ) ? (string) $shortcodes[0]['id'] : '';
    }

}
