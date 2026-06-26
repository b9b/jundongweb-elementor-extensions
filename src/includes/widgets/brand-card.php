<?php
/**
 * Brand card widget.
 *
 * @package JunDongWeb_Elementor_Extensions
 */

namespace JunDongWeb\ElementorExtensions\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Brand_Card extends Widget_Base {
	private const DEFAULT_ALIGNMENT = 'center';
	private const DEFAULT_IMAGE_POSITION = 'top';
	private const STYLE_HANDLE = 'jundongweb-ee-frontend';

	private function get_alignment_options(): array {
		return [
			'left'   => [
				'title' => esc_html__( 'Left', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-text-align-left',
			],
			'center' => [
				'title' => esc_html__( 'Center', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-text-align-center',
			],
			'right'  => [
				'title' => esc_html__( 'Right', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-text-align-right',
			],
		];
	}

	private function get_image_position_options(): array {
		return [
			'top'   => [
				'title' => esc_html__( 'Top', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-v-align-top',
			],
			'left'  => [
				'title' => esc_html__( 'Left', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-h-align-left',
			],
			'right' => [
				'title' => esc_html__( 'Right', 'jundongweb-elementor-extensions' ),
				'icon'  => 'eicon-h-align-right',
			],
		];
	}

	private function get_title_tag_options(): array {
		return [
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'h4'   => 'H4',
			'h5'   => 'H5',
			'h6'   => 'H6',
			'div'  => 'div',
			'span' => 'span',
			'p'    => 'p',
		];
	}

	private function get_safe_alignment( array $settings ): string {
		$alignment = $settings['alignment'] ?? self::DEFAULT_ALIGNMENT;

		if ( ! array_key_exists( $alignment, $this->get_alignment_options() ) ) {
			return self::DEFAULT_ALIGNMENT;
		}

		return $alignment;
	}

	private function get_safe_image_position( array $settings ): string {
		$image_position = $settings['image_position'] ?? self::DEFAULT_IMAGE_POSITION;

		if ( ! array_key_exists( $image_position, $this->get_image_position_options() ) ) {
			return self::DEFAULT_IMAGE_POSITION;
		}

		return $image_position;
	}

	private function get_safe_title_tag( array $settings ): string {
		$title_tag = $settings['title_tag'] ?? 'h3';

		if ( ! array_key_exists( $title_tag, $this->get_title_tag_options() ) ) {
			return 'h3';
		}

		return $title_tag;
	}

	private function get_image_html( array $settings ): string {
		$image = $settings['image'] ?? [];

		if ( empty( $image['url'] ) ) {
			return '';
		}

		$image_html = Group_Control_Image_Size::get_attachment_image_html( $settings, 'image', 'image' );

		if ( '' !== $image_html ) {
			return $image_html;
		}

		return sprintf(
			'<img src="%1$s" alt="%2$s" loading="lazy" />',
			esc_url( $image['url'] ),
			esc_attr( Control_Media::get_image_alt( $image ) )
		);
	}

	private function has_button_icon( array $settings ): bool {
		return ! empty( $settings['selected_icon']['value'] );
	}

	private function render_button_icon( array $settings, string $position ): void {
		if ( ! $this->has_button_icon( $settings ) || $position !== ( $settings['icon_position'] ?? 'after' ) ) {
			return;
		}

		$icon_class = 'jundongweb-ee-card__button-icon jundongweb-ee-card__button-icon--' . sanitize_html_class( $position );
		?>
		<span class="<?php echo esc_attr( $icon_class ); ?>">
			<?php Icons_Manager::render_icon( $settings['selected_icon'], [ 'aria-hidden' => 'true' ] ); ?>
		</span>
		<?php
	}

	public function get_name(): string {
		return 'jundongweb_ee_brand_card';
	}

	public function get_title(): string {
		return esc_html__( 'JunDongWeb Card', 'jundongweb-elementor-extensions' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_categories(): array {
		return [ 'jundongweb' ];
	}

	public function get_keywords(): array {
		return [
			'jundongweb',
			'brand',
			'card',
			'cta',
		];
	}

	public function get_style_depends(): array {
		return [ self::STYLE_HANDLE ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	private function register_content_controls(): void {
		$this->start_controls_section(
			'section_image',
			[
				'label' => esc_html__( 'Image', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Choose Image', 'jundongweb-elementor-extensions' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'image',
				'default'   => 'full',
				'separator' => 'none',
			]
		);

		$this->add_control(
			'image_position',
			[
				'label'   => esc_html__( 'Image Position', 'jundongweb-elementor-extensions' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => $this->get_image_position_options(),
				'default' => self::DEFAULT_IMAGE_POSITION,
				'toggle'  => false,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'jundongweb-elementor-extensions' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'JunDongWeb Elementor Extensions', 'jundongweb-elementor-extensions' ),
				'placeholder' => esc_html__( 'Enter your title', 'jundongweb-elementor-extensions' ),
				'label_block' => true,
				'ai'          => [
					'type' => 'text',
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title HTML Tag', 'jundongweb-elementor-extensions' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $this->get_title_tag_options(),
				'default' => 'h3',
			]
		);

		$this->add_control(
			'description',
			[
				'label'       => esc_html__( 'Description', 'jundongweb-elementor-extensions' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__( 'A clean starting point for custom JunDongWeb Elementor widgets.', 'jundongweb-elementor-extensions' ),
				'placeholder' => esc_html__( 'Enter your description', 'jundongweb-elementor-extensions' ),
				'ai'          => [
					'type' => 'textarea',
				],
			]
		);

		$this->add_control(
			'alignment',
			[
				'label'   => esc_html__( 'Alignment', 'jundongweb-elementor-extensions' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => $this->get_alignment_options(),
				'default' => self::DEFAULT_ALIGNMENT,
				'toggle'  => false,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button',
			[
				'label' => esc_html__( 'Button', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Show Button', 'jundongweb-elementor-extensions' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'jundongweb-elementor-extensions' ),
				'label_off'    => esc_html__( 'Hide', 'jundongweb-elementor-extensions' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Text', 'jundongweb-elementor-extensions' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Visit JunDongWeb', 'jundongweb-elementor-extensions' ),
				'placeholder' => esc_html__( 'Click here', 'jundongweb-elementor-extensions' ),
				'condition'   => [
					'show_button' => 'yes',
				],
				'ai'          => [
					'type' => 'text',
				],
			]
		);

		$this->add_control(
			'link',
			[
				'label'       => esc_html__( 'Link', 'jundongweb-elementor-extensions' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://www.jundongweb.com',
				'default'     => [
					'url' => 'https://www.jundongweb.com',
				],
				'condition'   => [
					'show_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'selected_icon',
			[
				'label'     => esc_html__( 'Icon', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::ICONS,
				'condition' => [
					'show_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'after',
				'options'   => [
					'before' => esc_html__( 'Before', 'jundongweb-elementor-extensions' ),
					'after'  => esc_html__( 'After', 'jundongweb-elementor-extensions' ),
				],
				'condition' => [
					'show_button' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$this->start_controls_section(
			'section_style_box',
			[
				'label' => esc_html__( 'Box', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'box_gap',
			[
				'label'      => esc_html__( 'Image Spacing', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 120,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Padding', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .jundongweb-ee-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card',
			]
		);

		$this->add_responsive_control(
			'box_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_image',
			[
				'label' => esc_html__( 'Image', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Width', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 20,
						'max' => 600,
					],
					'%'  => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__media' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__media img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'image_border',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__media img',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'image_box_shadow',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__media img',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_content',
			[
				'label' => esc_html__( 'Content', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_heading',
			[
				'label'     => esc_html__( 'Title', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__title',
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => esc_html__( 'Spacing', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 80,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'description_heading',
			[
				'label'     => esc_html__( 'Description', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'description_color',
			[
				'label'     => esc_html__( 'Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__description',
			]
		);

		$this->add_responsive_control(
			'description_spacing',
			[
				'label'      => esc_html__( 'Spacing', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 80,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__description' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_button',
			[
				'label' => esc_html__( 'Button', 'jundongweb-elementor-extensions' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'button_spacing',
			[
				'label'      => esc_html__( 'Spacing', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 80,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__button' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => esc_html__( 'Padding', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__button',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__button',
			]
		);

		$this->add_responsive_control(
			'button_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'selector' => '{{WRAPPER}} .jundongweb-ee-card__button',
			]
		);

		$this->start_controls_tabs( 'button_style_tabs' );

		$this->start_controls_tab(
			'button_style_normal',
			[
				'label' => esc_html__( 'Normal', 'jundongweb-elementor-extensions' ),
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_background_color',
			[
				'label'     => esc_html__( 'Background Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__button' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_style_hover',
			[
				'label' => esc_html__( 'Hover', 'jundongweb-elementor-extensions' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'label'     => esc_html__( 'Text Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__button:hover, {{WRAPPER}} .jundongweb-ee-card__button:focus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_hover_background_color',
			[
				'label'     => esc_html__( 'Background Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__button:hover, {{WRAPPER}} .jundongweb-ee-card__button:focus' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_hover_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'jundongweb-elementor-extensions' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .jundongweb-ee-card__button:hover, {{WRAPPER}} .jundongweb-ee-card__button:focus' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'button_icon_spacing',
			[
				'label'      => esc_html__( 'Icon Spacing', 'jundongweb-elementor-extensions' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 50,
					],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .jundongweb-ee-card__button-icon--before' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .jundongweb-ee-card__button-icon--after'  => 'margin-left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$title          = $settings['title'] ?? '';
		$title_tag      = tag_escape( $this->get_safe_title_tag( $settings ) );
		$description    = $settings['description'] ?? '';
		$show_button    = 'yes' === ( $settings['show_button'] ?? 'yes' );
		$button_text    = $settings['button_text'] ?? '';
		$link           = $settings['link'] ?? [];
		$alignment      = $this->get_safe_alignment( $settings );
		$image_position = $this->get_safe_image_position( $settings );
		$image_html     = $this->get_image_html( $settings );

		$this->add_render_attribute(
			'wrapper',
			[
				'class' => [
					'jundongweb-ee-card',
					'jundongweb-ee-card--align-' . sanitize_html_class( $alignment ),
					'jundongweb-ee-card--image-' . sanitize_html_class( $image_position ),
				],
			]
		);

		$this->add_render_attribute( 'body', 'class', 'jundongweb-ee-card__body' );

		if ( $show_button && ! empty( $link['url'] ) && ( '' !== $button_text || $this->has_button_icon( $settings ) ) ) {
			$this->add_link_attributes( 'button', $link );
			$this->add_render_attribute( 'button', 'class', 'jundongweb-ee-card__button' );
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php if ( '' !== $image_html ) : ?>
				<div class="jundongweb-ee-card__media">
					<?php echo wp_kses_post( $image_html ); ?>
				</div>
			<?php endif; ?>

			<div <?php $this->print_render_attribute_string( 'body' ); ?>>
				<?php if ( '' !== $title ) : ?>
					<<?php echo $title_tag; ?> class="jundongweb-ee-card__title"><?php echo esc_html( $title ); ?></<?php echo $title_tag; ?>>
				<?php endif; ?>

				<?php if ( '' !== $description ) : ?>
					<div class="jundongweb-ee-card__description"><?php echo wp_kses_post( $description ); ?></div>
				<?php endif; ?>

				<?php if ( $show_button && ! empty( $link['url'] ) && ( '' !== $button_text || $this->has_button_icon( $settings ) ) ) : ?>
					<a <?php $this->print_render_attribute_string( 'button' ); ?>>
						<?php $this->render_button_icon( $settings, 'before' ); ?>
						<?php if ( '' !== $button_text ) : ?>
							<span class="jundongweb-ee-card__button-text"><?php echo esc_html( $button_text ); ?></span>
						<?php endif; ?>
						<?php $this->render_button_icon( $settings, 'after' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
