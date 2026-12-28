<?php
/**
 * New content for single pages, by page slug. Current text => new text, then sections placed before existing ones.
 * Text or a place that no longer exists on the page is skipped, so later edits in WordPress win.
 */

function mespl_seo_pages() {
	return array(
	'waterproofing-services' => array(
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
	),
	'faisalabad' => array(
		'text'     => array(
			'Engineering And Solar Company In Faisalabad' => 'Solar Company In Faisalabad: Solar, MEP And HVAC',
			'MESPL (Murawat Engineering Services) is an EPCC company providing comprehensive engineering, construction and technical services in Faisalabad, Pakistan. Our services include solar PV systems and renewable energy, MEP engineering, HVAC systems, electrical installations, civil construction and renovation, UPS and diesel generators, fire alarm and firefighting systems, CCTV surveillance, access control, electric fencing, telecom infrastructure and facility management. We deliver integrated engineering solutions encompassing design, procurement, installation, testing, commissioning and operation &amp; maintenance (O&amp;M) for residential, commercial and industrial clients. Our technical teams are deployed in Faisalabad for site surveys, execution and maintenance.' => 'MESPL (Murawat Engineering Services) is a solar and engineering company working in Faisalabad. It designs and installs on-grid, hybrid and battery solar systems for textile mills, power looms, factories, shops and homes, from the site survey to the FESCO application and maintenance. The same company also handles MEP, HVAC, electrical, civil, generator, fire and security work.',
		),
		'sections' => array(
			'How Does Net Billing With FESCO Work?' => array(
				'heading' => 'Which Solar System Suits Your Mill, Power Loom Or Home?',
				'intro'   => 'If most of your work is in the day, an on-grid system usually pays back fastest. If you run at night or lose power often, you also need a battery or generator. Use this table as a starting point before the site survey.',
				'table'   => array(
					array( 'Your site', 'What usually suits it', 'Check first' ),
					array( 'Textile mill or factory with a day shift', 'Three-phase on-grid solar sized to the daytime load', 'Roof strength and sanctioned load' ),
					array( 'Mill that runs day and night', 'On-grid solar for the day, with grid, battery or generator at night', 'Night load and peak-hour units on the bill' ),
					array( 'Power-loom unit', 'On-grid or hybrid solar sized on the looms that run together', 'Motor starting current and supply hours' ),
					array( 'Plot in an industrial estate, such as M-3 Industrial City', 'On-grid solar that works with the generator', 'Which company supplies the connection' ),
					array( 'Shop or office', 'On-grid solar for daytime lights and ACs', 'Shade from nearby buildings' ),
					array( 'Home with frequent load shedding', 'Hybrid solar with a lithium battery', 'Which loads must stay on' ),
					array( 'Home with little load shedding', 'On-grid solar sized to daytime use', 'Units used in the day, not only the monthly total' ),
				),
			),
			'MESPL In Faisalabad: Common Questions' => array(
				'heading' => 'Solar In Faisalabad: What Owners Ask',
				'intro'   => 'Short answers for mill owners, power-loom units and homes in Faisalabad.',
				'faqs'    => array(
					'How do I choose the best solar company in Faisalabad?' => 'Compare companies on the same points: a site survey before the price, a design based on your bills, named panel and inverter models, earthing and protection, help with the FESCO application, and after-sales service in writing. Our guide on <a href="/how-to-choose-solar-company-pakistan/">how to choose a solar company</a> lists the full checks.',
					'How much solar does a power-loom unit need?' => 'Start with the units used in daylight hours, not the monthly total. As a rough guide, 1 kW of solar gives about 4 units a day on average over the year, so a unit that uses 400 units in the daytime needs about 100 kW. Check your own figures with the <a href="/solar-system-size-calculator/">solar system size calculator</a>.',
					'Is solar worth it for a textile mill under net billing?' => 'It can be, because a mill can use most of its solar power as it is produced. Each unit used on site replaces a unit bought at the full tariff, while an exported unit earns much less. The system should therefore be sized to the daytime load. See <a href="/solar-for-factories-commercial-buildings/">solar for factories</a>.',
					'Can a battery system run a factory at night?' => 'It can, but running a whole mill all night on batteries needs a very large and costly system. Industrial battery storage is more often used to cover short outages, protect sensitive machines or reduce peak-hour units. Read about <a href="/battery-energy-storage-systems/">battery energy storage systems</a>.',
					'What battery backup does a home in Faisalabad need?' => 'List the loads that must stay on, such as fans, lights, the fridge and internet, and the hours of outage. Multiply the watts by the hours to get the energy needed, then add a margin. The <a href="/solar-battery-calculator/">solar battery calculator</a> gives a first estimate in kWh and Ah.',
					'Do dust, cotton lint and smog reduce solar output?' => 'Yes. Dust and lint settle on the panels, and winter smog cuts the sunlight that reaches them. Panels near mills and busy roads need cleaning more often, early in the morning and with soft tools. See <a href="/solar-panel-cleaning-dusty-cities/">solar panel cleaning in dusty cities</a>.',
				),
			),
		),
	),
	'rawalpindi' => array(
		'text'     => array(
			'Engineering And Solar Company In Rawalpindi' => 'Solar Company In Rawalpindi: Solar, MEP And HVAC',
			'MESPL is an EPCC company in Rawalpindi: solar PV, MEP, HVAC, electrical, civil construction, UPS, generators, fire and security systems.' => 'Solar company in Rawalpindi for homes, shops and plazas: on-grid and hybrid systems, free site survey, IESCO application help and maintenance. Call MESPL.',
			'MESPL (Murawat Engineering Services) is an EPCC company providing comprehensive engineering, construction and technical services in Rawalpindi, Pakistan. Our services include solar PV systems and renewable energy, MEP engineering, HVAC systems, electrical installations, civil construction and renovation, UPS and diesel generators, fire alarm and firefighting systems, CCTV surveillance, access control, electric fencing, telecom infrastructure and facility management. We deliver integrated engineering solutions encompassing design, procurement, installation, testing, commissioning and operation &amp; maintenance (O&amp;M) for residential, commercial and industrial clients. Our technical teams are deployed in Rawalpindi for site surveys, execution and maintenance.' => 'MESPL (Murawat Engineering Services) is a solar and engineering company working in Rawalpindi, with its head office close by in PWD Society, Islamabad. It designs and installs on-grid and hybrid solar systems for homes, shops, plazas and schools, from a free site survey to the IESCO application and maintenance. The same company also handles MEP, HVAC, electrical, civil, UPS, generator, fire and security work.',
			'We install solar systems, UPS, generators and electrical work for homes, shops, offices and factories across Rawalpindi.</p>' => 'We install solar systems, UPS, generators and electrical work for homes, shops, offices and factories across Rawalpindi.</p><p><em>Last updated: 28 December 2026</em></p>',
			'Our Services In Rawalpindi' => 'Which Services Does MESPL Provide In Rawalpindi?',
			'Choosing a system for a Rawalpindi home' => 'What Size Solar System Does A Rawalpindi Home Need?',
			'Most 5 to 10 marla homes in Rawalpindi choose a 5kW to 8kW system, and 1 kanal homes usually choose 10kW to 12kW, depending on how many ACs run during the day.' => 'A 5 marla home in Rawalpindi usually needs 3kW to 5kW, a 10 marla home 6kW to 8kW and a 1 kanal home 10kW to 12kW, depending on how many ACs run during the day.',
			'Net billing (formerly net metering) with IESCO in Rawalpindi' => 'How Does Net Billing With IESCO Work In Rawalpindi?',
			'Areas we cover in Rawalpindi' => 'Which Areas Of Rawalpindi Do We Cover?',
		),
		'sections' => array(
			'How Does Net Billing With IESCO Work In Rawalpindi?' => array(
				'heading' => 'Which Solar System Suits Your Rawalpindi Property?',
				'intro'   => 'Most homes choose on-grid solar where the supply is steady, and hybrid solar where outages are frequent. Panel numbers below are for panels of about 585 W, and a site survey confirms the final size.',
				'table'   => array(
					array( 'Property', 'Typical system', 'Check first' ),
					array( '5 marla house', '3kW to 5kW, about 6 to 9 panels', 'Shade from taller houses next door' ),
					array( '10 marla house', '6kW to 8kW, about 11 to 14 panels', 'How many ACs run in the day' ),
					array( '1 kanal house', '10kW to 12kW, about 18 to 21 panels', 'Sanctioned load on the IESCO bill' ),
					array( 'Upper or rented portion', 'Small hybrid system or a UPS', 'Roof rights and whose name the meter is in' ),
					array( 'Shop in a market', 'On-grid solar sized to shop hours', 'Permission to use a shared roof' ),
					array( 'Plaza or office', 'Three-phase on-grid solar that works with the generator', 'Roof strength and space around AC units' ),
					array( 'School or clinic', 'On-grid solar, with battery backup for the loads that matter', 'Which rooms must stay on in an outage' ),
				),
			),
			'Frequently asked questions' => array(
				'heading' => 'Solar In Rawalpindi: What Homeowners Ask',
				'intro'   => 'Short answers to read before you compare quotations.',
				'faqs'    => array(
					'Which solar company in Rawalpindi should I choose?' => 'Choose one that visits your roof before it quotes and puts every item in writing. Ask who does the installation, which panel and inverter models are included, how the system is earthed, who files the IESCO application and who comes when something fails. See our checks for <a href="/how-to-choose-solar-company-pakistan/">choosing a solar company</a>.',
					'How much roof space does a solar system need?' => 'Plan for roughly 70 to 100 square feet of shade-free roof per kW, so a 5kW system needs about 350 to 500 square feet. Water tanks, stair rooms and parapet walls reduce the usable area. A raised structure can help keep the roof usable. Try the <a href="/solar-system-size-calculator/">solar system size calculator</a>.',
					'Do I need permission from my housing society or cantonment board?' => 'It depends on where you live. Housing societies and cantonment areas can have their own building rules, especially for raised structures. Ask your society or board office before you order, and get the answer in writing. This is separate from the IESCO application.',
					'Can solar panels handle Rawalpindi storms?' => 'Yes, when the structure is designed and fixed for wind. Strong winds before and during the monsoon lift panels from below, so the frame, base plates and bolts matter as much as the panels. Ask how the structure is anchored, how bolt holes are sealed and how the frame is earthed.',
					'Will solar run my AC in Rawalpindi?' => 'Yes, if the system is sized for it. A 1.5 ton inverter AC typically uses 1 to 1.8 kW while running, so daytime cooling is a good match for solar. At night the AC runs on the grid or on a battery large enough for it. Compare <a href="/on-grid-vs-hybrid-solar-system-pakistan/">on-grid and hybrid solar</a>.',
					'How much less does solar produce in winter and monsoon?' => 'Output falls on cloudy monsoon days and in the short days of winter, and the drop changes from day to day. A fair quotation therefore uses the average for the whole year, not the best summer day. Ask the installer to show the expected units for each month.',
				),
			),
		),
	),
	);
}
