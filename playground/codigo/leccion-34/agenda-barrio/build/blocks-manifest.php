<?php
// This file is generated. Do not modify it manually.
return array(
	'agenda' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'agenda-barrio/agenda',
		'version' => '0.7.0',
		'title' => 'Agenda del barrio',
		'category' => 'widgets',
		'icon' => 'calendar-alt',
		'description' => 'Muestra las próximas actividades.',
		'keywords' => array(
			'actividades',
			'eventos',
			'calendario'
		),
		'textdomain' => 'agenda-barrio',
		'attributes' => array(
			'titulo' => array(
				'type' => 'string',
				'default' => ''
			),
			'cantidad' => array(
				'type' => 'integer',
				'default' => 3
			),
			'lugar' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'example' => array(
			'attributes' => array(
				'cantidad' => 2
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'agenda-barrio',
		'render' => 'file:./render.php'
	)
);
