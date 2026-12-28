<?php
/**
 * New content for /waterproofing-services/. Current text => new text, then sections placed before existing ones.
 * Text or a place that no longer exists on the page is skipped, so later edits in WordPress win.
 */

function mespl_seo_waterproofing() {
	return array(
		'text'     => array(
			'Waterproofing Services In Pakistan: Roof Waterproofing And Leak Protection' => 'Roof Waterproofing Services In Pakistan, From Inspection To Water Test',
			'Waterproofing services in Pakistan: roof, basement, bathroom and water tank waterproofing, with inspection, surface repair, ponding test and quotation.' => 'Roof waterproofing services in Pakistan for homes, plazas and factories: leak inspection, crack repair, membrane or coating, water test and a written quote.',
			'Waterproofing protects a building from water getting into its roof, basement, bathrooms and tanks. MESPL provides waterproofing services in Pakistan for homes, offices, plazas and industrial buildings: it inspects the building, finds where water gets in, repairs the surface and applies the method that suits it, then tests it before handover.' => 'MESPL provides roof waterproofing services in Pakistan for homes, offices, plazas and factories, and also treats basements, bathrooms and water tanks. The work starts with an inspection to find where water gets in. The team then repairs cracks, joints and slopes, applies a membrane or coating that suits the roof, and tests it with water where the area allows.',
			'Last updated: 23 December 2026' => 'Last updated: 28 December 2026',
			'"serviceType": "Waterproofing"' => '"serviceType": ["Roof waterproofing", "Basement waterproofing", "Bathroom waterproofing", "Water tank waterproofing", "Leak inspection and repair"]',
		),

		// Heading of the existing section that the new one goes before => new section.
		'sections' => array(
			'What Are The Signs Your Building Needs Waterproofing?' => array(
				'heading' => 'Which Waterproofing Is Right For Your Roof?',
				'intro'   => 'For a large, open flat roof, a bituminous membrane is the usual choice. For a roof full of pipes, tanks and corners, a liquid applied membrane is easier to seal. Find your situation below, then confirm it with an inspection.',
				'table'   => array(
					array( 'Your situation', 'What usually suits it', 'Check first' ),
					array( 'Large, open concrete roof', 'Bituminous membrane, with sealed overlaps', 'Slopes run to the drains' ),
					array( 'Roof with many pipes, tanks and corners', 'Liquid applied membrane', 'The surface is clean and dry' ),
					array( 'Roof used for sitting or walking', 'Membrane under a screed or tiles', 'The slab can carry the added weight' ),
					array( 'Old layer is lifting or blistered', 'Remove the loose layer, repair, then a full system', 'Water is not trapped underneath' ),
					array( 'Rooms below get very hot', 'White or reflective top coat, or insulation with the waterproofing', 'The coating is made for roofs in direct sun' ),
					array( 'Damp basement that cannot be dug out', 'Crystalline or cementitious treatment from inside, with crack injection', 'Where the ground water enters' ),
					array( 'Leaking water tank', 'Cementitious or crystalline treatment', 'The product is safe for drinking water' ),
				),
			),
			'Waterproofing Services: Common Questions' => array(
				'heading' => 'What Should You Know Before You Hire A Waterproofing Company?',
				'intro'   => 'Compare companies on what they will do to your roof, not only on the rate per square foot.',
				'faqs'    => array(
					'What should a waterproofing quotation include?' => 'It should name the method and product, the number of coats or layers, the area in square feet, crack and slope repairs, the treatment of parapets, pipes and drains, the water test, and the warranty terms. If two quotations differ a lot in price, check whether one of these items is missing.',
					'How long does roof waterproofing take?' => 'It depends on the roof area, the repairs, the number of coats and the weather. Allow time for each stage: cleaning and repairs, drying, the coats or membrane, curing as the maker specifies, and a water test, which often runs for 24 to 48 hours. Rain stops the work, so plan it for dry weather.',
					'How is a waterproofed roof tested?' => 'The drains are plugged and the roof is covered with shallow water, often for 24 to 48 hours, while the ceiling below is checked for damp. Water is heavy: every 10 cm adds about 100 kg per square metre. An engineer should therefore confirm that the slab can carry it, or a hose test is used instead.',
					'Does roof waterproofing come with a warranty?' => 'It varies by company and product, so ask for the terms in writing before work starts. Check how many years it runs, whether it covers workmanship as well as material, and what cancels it, such as drilling through the layer for a solar stand, dish or water tank.',
					'Should I waterproof the roof before installing solar panels?' => 'Yes, if the roof already leaks or its waterproofing is old. Doing it later means removing the panels and stands. Every bolt that goes through the roof must also be sealed. MESPL does both waterproofing and <a href="/renewable-energy-solutions/">solar installation</a>, so the two jobs can be planned together.',
					'How does the weather in my city affect the choice?' => 'In <a href="/locations/islamabad/">Islamabad</a> and <a href="/locations/rawalpindi/">Rawalpindi</a>, heavy monsoon rain makes slopes and drains the first thing to check. In <a href="/locations/lahore/">Lahore</a> and <a href="/locations/faisalabad/">Faisalabad</a>, strong summer heat opens cracks, so a flexible layer helps. In <a href="/locations/karachi/">Karachi</a>, humid, salty air speeds up rust in cracked concrete. In the cold northern areas, water that freezes inside cracks widens them.',
					'What should I send to get a quotation?' => 'Send photos of the damp areas inside, photos of the whole roof with its drains and parapets, the approximate size, the age of the building, any earlier waterproofing and your location. WhatsApp them to <a href="https://wa.me/923205726330">+92 320 5726330</a>. The final quotation follows an inspection.',
				),
			),
		),
	);
}
