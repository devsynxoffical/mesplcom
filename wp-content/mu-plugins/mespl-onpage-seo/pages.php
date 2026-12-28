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
					'What should I send to get a quotation?' => 'Send photos of the damp areas inside, photos of the whole roof with its drains and parapets, the approximate size, the age of the building, any earlier waterproofing and your location. Send them <a href="https://wa.me/923395151055">on WhatsApp</a>. The final quotation follows an inspection.',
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
	'sargodha' => array(
		'text'     => array(
			'Engineering And Solar Company In Sargodha' => 'Solar Company In Sargodha For Farms, Homes And Businesses',
			'MESPL is an EPCC company in Sargodha: solar PV, MEP, HVAC, electrical, civil construction, UPS, generators, fire and security systems.' => 'Solar company in Sargodha for tube wells, homes and businesses: solar pump drives, on-grid and hybrid systems, free site survey and FESCO application help.',
			'MESPL (Murawat Engineering Services) is an EPCC company providing comprehensive engineering, construction and technical services in Sargodha, Pakistan. Our services include solar PV systems and renewable energy, MEP engineering, HVAC systems, electrical installations, civil construction and renovation, UPS and diesel generators, fire alarm and firefighting systems, CCTV surveillance, access control, electric fencing, telecom infrastructure and facility management. We deliver integrated engineering solutions encompassing design, procurement, installation, testing, commissioning and operation &amp; maintenance (O&amp;M) for residential, commercial and industrial clients. Our technical teams are deployed in Sargodha for site surveys, execution and maintenance.' => 'MESPL (Murawat Engineering Services) is a solar and engineering company working in Sargodha. It designs and installs solar tube wells for farms and orchards, and on-grid and hybrid solar systems for homes, shops and cold stores, from a free site survey to the FESCO application and maintenance. The same company also handles MEP, HVAC, electrical, civil, UPS, generator, fire and security work.',
			'solar, UPS and generator systems for homes and businesses in Sargodha.</p>' => 'solar, UPS and generator systems for homes and businesses in Sargodha.</p><p><em>Last updated: 28 December 2026</em></p>',
			'Our Services In Sargodha' => 'Which Services Does MESPL Provide In Sargodha?',
			'Solar tube wells for Sargodha\'s orchards' => 'How Do Solar Tube Wells Help Sargodha Farmers?',
			'Net billing (formerly net metering) with FESCO in Sargodha' => 'How Does Net Billing With FESCO Work In Sargodha?',
			'Areas we cover in Sargodha' => 'Which Areas Of Sargodha Do We Cover?',
			'<p>Yes.</p>' => '<p>Yes. MESPL\'s head office is in Islamabad, and its engineers travel to Sargodha for the site survey, installation and maintenance visits. Agree the visit dates and the service terms in the written quotation.</p>',
			'"text":"<p>Yes.<\/p>"' => '"text":"<p>Yes. MESPL\'s head office is in Islamabad, and its engineers travel to Sargodha for the site survey, installation and maintenance visits. Agree the visit dates and the service terms in the written quotation.<\/p>"',
		),
		'sections' => array(
			'How Does Net Billing With FESCO Work In Sargodha?' => array(
				'heading' => 'What Size Solar System Do You Need In Sargodha?',
				'intro'   => 'For a tube well, start from the motor size in HP and the water depth. For a house, start from the units on the bill. These are typical sizes, and a site survey confirms the final design.',
				'table'   => array(
					array( 'What you want to run', 'Typical solar size', 'Check first' ),
					array( '5 HP tube well', 'About 5 to 6 kW', 'Water depth and hours of pumping' ),
					array( '10 HP tube well', 'About 10 to 11 kW', 'Condition of the existing motor' ),
					array( '15 HP tube well', 'About 15 to 17 kW', 'Space for panels away from tree shade' ),
					array( '20 HP tube well', 'About 20 to 22 kW', 'Cable length from the panels to the motor' ),
					array( '5 marla house', '3kW to 5kW', 'Shade on the roof' ),
					array( '10 marla house', '6kW to 8kW', 'How many ACs run in the day' ),
					array( 'Cold store or packing unit', 'Sized from the cooling load and the bill', 'Backup supply for night and outages' ),
				),
			),
			'Frequently asked questions' => array(
				'heading' => 'Solar In Sargodha: What Farmers And Homeowners Ask',
				'intro'   => 'Short answers to read before you pay an advance.',
				'faqs'    => array(
					'How do I find the best solar company in Sargodha?' => 'Look for one that visits the site before it gives a price. For a tube well it should ask about the water depth, test the motor and name the pump drive model. For a house it should ask for your bills. In both cases, get the service terms in writing. See <a href="/how-to-choose-solar-company-pakistan/">how to choose a solar company</a>.',
					'Should I buy panels from a solar shop or hire a company?' => 'A shop sells you panels and an inverter. An installation company also designs the system, fixes the structure, does the wiring and earthing, and tests it. If you buy the parts yourself, agree in writing who is responsible if the system does not perform, because the seller and the installer can each blame the other.',
					'Is a solar tube well cheaper to run than diesel?' => 'In daily running, yes, because sunlight is free and there is no fuel, oil or engine overhaul. The panels and drive cost more at the start. To compare, add up one full year of diesel and repairs and set it against the quotation. The more days you pump, the faster solar pays back.',
					'Can one solar system run my tube well and my house?' => 'It can, but it must be designed that way. A tube well usually runs through a pump drive, while a house needs an on-grid or hybrid inverter. A changeover lets the same panels feed one or the other. Tell the engineer before the design starts, because adding it later costs more.',
					'Where should the panels go on a farm?' => 'Choose open ground facing south, clear of tree shade all day, close to the bore and above any level where water stands. Citrus trees grow, so allow for their future height. Use concrete foundations, proper earthing and a fence, and leave space to walk between rows for cleaning.',
					'Does winter fog reduce solar output in Sargodha?' => 'Yes. On foggy mornings the system starts late and gives fewer units, and it recovers once the fog clears. Size the system on the average for the year, and keep grid or generator backup for a pump that must run every day. Regular <a href="/solar-panel-cleaning-dusty-cities/">panel cleaning</a> also helps.',
				),
			),
		),
	),
	'peshawar' => array(
		'text'     => array(
			'Engineering And Solar Company In Peshawar' => 'Solar Company In Peshawar: Hybrid Solar And Battery Backup',
			'MESPL is an EPCC company in Peshawar: solar PV, MEP, HVAC, electrical, civil construction, UPS, generators, fire and security systems.' => 'Solar company in Peshawar for homes, shops and offices: hybrid solar with battery backup, free site survey, PESCO application help and maintenance.',
			'MESPL (Murawat Engineering Services) is an EPCC company providing comprehensive engineering, construction and technical services in Peshawar, Pakistan. Our services include solar PV systems and renewable energy, MEP engineering, HVAC systems, electrical installations, civil construction and renovation, UPS and diesel generators, fire alarm and firefighting systems, CCTV surveillance, access control, electric fencing, telecom infrastructure and facility management. We deliver integrated engineering solutions encompassing design, procurement, installation, testing, commissioning and operation &amp; maintenance (O&amp;M) for residential, commercial and industrial clients. Our technical teams are deployed in Peshawar for site surveys, execution and maintenance.' => 'MESPL (Murawat Engineering Services) is a solar and engineering company working in Peshawar. It designs and installs hybrid solar systems with battery backup, and on-grid systems, for homes, shops and offices, from a free site survey to the PESCO application and maintenance. The same company also handles MEP, HVAC, electrical, civil, UPS, generator, fire and security work.',
			'UPS and generators for homes, shops and offices in Peshawar.</p>' => 'UPS and generators for homes, shops and offices in Peshawar.</p><p><em>Last updated: 28 December 2026</em></p>',
			'Our Services In Peshawar' => 'Which Services Does MESPL Provide In Peshawar?',
			'Solar in Peshawar: backup comes first' => 'Which Solar System Is Best For Load Shedding In Peshawar?',
			'Net billing (formerly net metering) with PESCO in Peshawar' => 'How Does Net Billing With PESCO Work In Peshawar?',
			'Areas we cover in Peshawar' => 'Which Areas Of Peshawar Do We Cover?',
		),
		'sections' => array(
			'How Does Net Billing With PESCO Work In Peshawar?' => array(
				'heading' => 'How Much Battery Backup Do You Need In Peshawar?',
				'intro'   => 'Multiply the load in watts by the hours of outage, then add spare capacity. The examples below assume that 80 percent of the battery is used. Your own appliances change the figures, so treat them as a first estimate.',
				'table'   => array(
					array( 'What stays on', 'Battery needed', 'Outage', 'Load' ),
					array( 'Home: fans, lights and internet', 'About 1.5 kWh', '4 hours', 'About 300 W' ),
					array( 'Home: the same, plus a fridge, for 4 hours', 'About 2.5 kWh', '4 hours', 'About 500 W' ),
					array( 'Home: the same, plus a fridge, for 8 hours', 'About 5 kWh', '8 hours', 'About 500 W' ),
					array( 'Home: the same, plus one inverter AC', 'About 6.5 kWh', '3 hours', 'About 1,700 W' ),
					array( 'Shop: lights, fans and a computer', 'About 3 kWh', '6 hours', 'About 400 W' ),
					array( 'Small office: computers, lights and fans', 'About 7.5 kWh', '6 hours', 'About 1,000 W' ),
				),
			),
			'Frequently asked questions' => array(
				'heading' => 'Solar In Peshawar: Questions Before You Buy',
				'intro'   => 'Short answers for homes, shops and offices that lose power often.',
				'faqs'    => array(
					'How do I get advice on a solar system in Peshawar?' => 'Keep three things ready: a photo of a recent PESCO bill, photos of the roof, and a list of what must stay on during load shedding with the hours of outage. Call <a href="tel:+923205726330">+92 320 5726330</a> or send them <a href="https://wa.me/923395151055">on WhatsApp</a>, and MESPL will arrange a site survey before giving a written quotation.',
					'What makes a good solar company in Peshawar?' => 'It asks about your outages before it talks about panels. It should size the battery from your load and hours, name the inverter, battery and panel models, separate the backup circuits from the rest of the house, and explain who will visit if a fault appears. Our guide to <a href="/how-to-choose-solar-company-pakistan/">choosing a solar company</a> has the full list.',
					'Is a lithium or tubular battery better for long outages?' => 'Lithium usually suits long or repeated outages, because it charges faster, can be used more deeply and needs no water. A tubular battery costs less at the start but takes longer to recharge, which is a problem when the supply returns for only a short time. Compare <a href="/lithium-vs-tubular-battery-solar/">lithium and tubular batteries</a>.',
					'Does a hybrid system still work when the voltage is low?' => 'Yes, in most cases. A hybrid inverter accepts grid power only within a set voltage range. When the supply drops below it, the inverter runs the house from solar and battery instead. Tell the engineer about low voltage at your address, so the inverter and its settings are chosen for it.',
					'How can I check that panels from a dealer are genuine?' => 'Ask for the brand, model and serial numbers in writing before you pay, and check them with the manufacturer or its official distributor. Compare the label on the back of each panel with the invoice when they arrive. Keep the warranty document, because a warranty without matching serial numbers is hard to claim.',
					'What size hybrid system does a Peshawar home need?' => 'A 5 marla home usually needs 3kW to 5kW and a 10 marla home 6kW to 8kW. A hybrid system must also recharge the battery during the day, so homes with long outages are often at the upper end. Check your own figures with the <a href="/solar-system-size-calculator/">solar system size calculator</a>.',
				),
			),
		),
	),
	'ups-sales-services' => array(
		'text'     => array(
			'UPS Sales, Installation And Prices In Pakistan' => 'UPS Sales, Installation And Repair In Pakistan',
			'Get today&#039;s UPS price in Pakistan for home and online UPS and battery banks. MESPL supplies, installs and repairs UPS. Ask for a quote on WhatsApp.' => 'UPS sales, installation, repair and battery replacement in Pakistan for homes, shops, offices and hospitals. Get today&#039;s price for your load on WhatsApp.',
			'Comparing UPS prices in Pakistan? MESPL supplies, installs and maintains home and online UPS systems and battery banks, and confirms today&#8217;s price for your exact load on WhatsApp, because prices change with the dollar rate.' => 'MESPL (Murawat Engineering Services) sells, installs, repairs and maintains UPS systems in Pakistan. It covers home UPS, online UPS and battery banks for homes, shops, offices, banks and hospitals, including UPS bought from other companies. UPS prices change with the dollar rate, so MESPL confirms today&#8217;s price for your exact load on WhatsApp.',
			'Last updated: 20 December 2026' => 'Last updated: 28 December 2026',
			'<li>Parts Cleaning and</li><li>Refurbishment</li>' => '<li>Parts Cleaning and Refurbishment</li>',
			'"serviceType": "UPS sales, installation and maintenance"' => '"serviceType": ["UPS sales", "UPS installation", "UPS repair", "UPS maintenance", "UPS battery replacement"]',
		),
		'sections' => array(
			'Which UPS Type Suits Your Load?' => array(
				'heading' => 'What Size UPS And Battery Do You Need?',
				'intro'   => 'These examples use the same formula as our <a href="/ups-battery-backup-calculator/">UPS battery backup calculator</a>, with lead-acid batteries. They are first estimates. Fridges, pumps and motors draw extra power when they start, so they can need a larger UPS.',
				'table'   => array(
					array( 'What you want to run', 'UPS size', 'Battery bank', 'Load and backup' ),
					array( 'Home: fans, lights and router', 'At least 500 VA', 'About 235 Ah at 12 V', '300 W for 4 hours' ),
					array( 'Home: the same, plus a fridge', 'At least 800 VA', 'About 200 Ah at 24 V', '500 W for 4 hours' ),
					array( 'Shop: lights, computer and CCTV', 'At least 1.25 kVA', 'About 235 Ah at 24 V', '800 W for 3 hours' ),
					array( 'Office: several computers and network', 'At least 2.5 kVA, online', 'About 150 Ah at 48 V', '1,500 W for 2 hours' ),
					array( 'Small server rack', 'At least 4 kVA, online', 'About 120 Ah at 48 V', '2,400 W for 1 hour' ),
				),
			),
			'UPS Systems: Common Questions' => array(
				'heading' => 'UPS Shop, Installation And Repair: What Buyers Ask',
				'intro'   => 'Short answers to read before you buy a new UPS or pay for a repair.',
				'faqs'    => array(
					'Where can I find a UPS installer or repair service near me?' => 'MESPL is based in PWD Society, Islamabad, and also works in other cities. See the pages for <a href="/locations/islamabad/ups/">UPS in Islamabad</a>, <a href="/locations/lahore/ups/">Lahore</a> and <a href="/locations/karachi/ups/">Karachi</a>, or <a href="/locations/">all cities we serve</a>. Call <a href="tel:+923205726330">+92 320 5726330</a> to check a visit to your address.',
					'Should I repair my UPS or replace it?' => 'Test the batteries first, because weak batteries are a common reason for short backup and cost less than a new UPS. Repair usually makes sense when the fault is small and parts are available. Replace the UPS when faults keep returning, parts are hard to find, or your load has grown beyond its rating.',
					'Why does my UPS keep beeping or switch off early?' => 'The usual causes are weak batteries, too much load, a loose battery connection or a charging fault. Switch off heavy appliances and see if the alarm stops. If it continues, note the light or error code and call a technician. Do not open the UPS yourself, because it can hold a dangerous voltage even when unplugged.',
					'Can I get an APC or other branded UPS repaired?' => 'MESPL repairs UPS systems supplied by other companies. Send the brand, model and fault code, so the engineer can check whether parts are available. If the UPS is still under warranty, contact the seller or the brand’s authorised service centre first, because a repair by anyone else may cancel the warranty.',
					'Is it better to buy from a UPS shop or an installation company?' => 'For one small UPS with a plug, a shop is enough. For a battery bank, an online UPS or a whole office, choose a company that also measures the load, sizes the cables and breakers, fits a separate backup circuit and tests the backup time. Then one company is responsible for the result.',
					'What should I send to get a UPS quotation?' => 'Send a list of what must stay on, the hours of backup you need, your city, and photos of the electrical board and the place for the batteries. For a repair, add the brand, model and a photo of the display. Send them <a href="https://wa.me/923395151055">on WhatsApp</a>.',
				),
			),
		),
	),
	'hvac-system-types' => array(
		'text'     => array(
			'HVAC means heating, ventilation and air conditioning. Compare split, ducted, packaged, VRF and chilled water systems and see which suits your building.' => 'An HVAC system heats, cools and brings fresh air into a building. See the 5 types, the main units and which one suits offices, hospitals, hotels and factories.',
			'HVAC means heating, ventilation and air conditioning: the systems that control temperature, fresh air and air quality in a building.' => 'An HVAC system is the equipment that heats, cools and brings fresh air into a building. HVAC stands for heating, ventilation and air conditioning.',
			'Last updated: 16 December 2026' => 'Last updated: 28 December 2026',
			'2026-12-16T05:49:23+00:00'      => '2026-12-28T10:00:00+00:00',
		),
		'sections' => array(
			'Which HVAC System Suits Offices?' => array(
				'heading' => 'What Are The Main Units In An HVAC System?',
				'intro'   => 'Every HVAC system makes cooling or heating, moves the air, and controls both. These are the units you will see named in a design or a quotation.',
				'table'   => array(
					array( 'HVAC unit', 'What it does', 'Where it sits' ),
					array( 'Outdoor (condensing) unit', 'Releases the heat taken from the rooms', 'Roof, balcony or open ground' ),
					array( 'Indoor unit', 'Cools or heats the air in a room', 'Wall, ceiling or above a false ceiling' ),
					array( '<a href="/chillers-air-handling-units/">Chiller</a>', 'Makes chilled water for a large building', 'Plant room, roof or yard' ),
					array( '<a href="/what-is-an-air-handling-unit/">Air handling unit (AHU)</a>', 'Filters, cools and supplies air to large areas', 'Plant room or roof' ),
					array( 'Fan coil unit (FCU)', 'Cools one room with chilled water', 'Above the ceiling or on the wall' ),
					array( '<a href="/ac-ducting-ventilation/">Ducts and grilles</a>', 'Carry air to the rooms and back', 'Above the false ceiling and in shafts' ),
					array( 'Fresh air and exhaust fans', 'Bring in outside air and remove stale air', 'Roof, outside walls, toilets and kitchens' ),
					array( 'Thermostat and controls', 'Hold the set temperature and running times', 'In the room or a control panel' ),
				),
			),
			'VRF Or Chilled Water: Which Suits A Large Building?' => array(
				'heading' => 'Which HVAC System Suits Your Type Of Building?',
				'intro'   => 'This is the usual starting point for each building. The cooling load, the budget and the space for equipment decide the final choice.',
				'table'   => array(
					array( 'Building', 'Usual choice', 'Do not forget' ),
					array( 'House or flat', 'Inverter split ACs, or VRF for a large house', 'Space for the outdoor units' ),
					array( 'Small office or clinic', 'Split or ducted split units', 'Fresh air supply' ),
					array( 'Multi-floor office or plaza', 'VRF system', 'Separate control for each tenant' ),
					array( 'Hotel', 'VRF, or chilled water for a large hotel', 'Quiet units and bathroom exhaust' ),
					array( 'Hospital', 'Chilled water with air handling units', 'Filtration, room pressure and standby units' ),
					array( 'Mall or university', 'Chilled water system', 'Plant room, pumps and shafts' ),
					array( 'Restaurant or marriage hall', 'Packaged or ducted units', 'Kitchen exhaust and extra load from crowds' ),
					array( 'Factory', 'Ventilation, with cooling only where needed', 'Heat and fumes from machines' ),
				),
			),
			'Frequently asked questions' => array(
				'heading' => 'HVAC Systems: What Building Owners Ask',
				'intro'   => 'Short answers to read before you speak to a contractor.',
				'faqs'    => array(
					'What is the difference between HVAC and AC?' => 'AC only cools the air and removes some moisture. HVAC covers cooling, heating and ventilation together, including fresh air, exhaust and filtration. A split AC in a bedroom is air conditioning. A hospital system that cools, filters and brings in fresh air is a full HVAC system.',
					'What is a centralized HVAC system for a large facility?' => 'It is a system where the main equipment sits in one place and serves the whole building. In a chilled water system, chillers cool water, pumps send it round, and air handling units and fan coil units cool the rooms. It suits hospitals, malls and campuses, and it needs a plant room and trained operators.',
					'What is an HVAC room?' => 'It is the plant room that holds equipment such as chillers, pumps, air handling units and control panels. It needs enough space around each machine for service, ventilation, drainage, power and noise control. Plan it with the architect early, because adding one to a finished building is difficult.',
					'Can an HVAC system heat a building in winter?' => 'Yes, if it is designed for it. Heat pump split units and heat pump VRF systems can both cool and heat. A chilled water system needs a separate source of hot water, such as a boiler or a heat pump chiller. This matters most in colder places such as <a href="/locations/abbottabad/">Abbottabad</a> and <a href="/locations/gilgit/">Gilgit</a>.',
					'What is the difference between commercial and industrial HVAC?' => 'Commercial HVAC keeps people comfortable in offices, shops, hotels and hospitals. Industrial HVAC also protects a process or product, so it deals with machine heat, dust, fumes and sometimes strict temperature or humidity. Industrial systems often rely on large fans and ducting, with cooling only in selected areas.',
					'What should I send to get an HVAC design or quotation?' => 'Send the floor plans, the city, the use of each area, the number of people, the working hours and any equipment that gives off heat. For an existing building, add photos of the ceiling space, the roof and the electrical panel. Send them <a href="https://wa.me/923395151055">on WhatsApp</a>, or read about our <a href="/hvac-solutions/">HVAC services</a>.',
				),
			),
		),
	),
	'plumbing-services' => array(
		'text'     => array(
			'Plumbing services for buildings in Islamabad and across Pakistan: water supply, drainage, booster pumps, tanks and hot water, pressure tested.' => 'Plumbing services in Islamabad and across Pakistan: water supply, drainage and sewerage, pumps for low water pressure, tanks, hot water and leak repair.',
			'Plumbing services cover the water supply, drainage, pumps, tanks and hot water systems that a building needs every day. MESPL designs, installs, tests and maintains plumbing for offices, plazas, hospitals, schools, factories and residential buildings in Islamabad and across Pakistan, planned together with HVAC, electrical and fire fighting as part of the MEP works.' => 'MESPL (Murawat Engineering Services) provides plumbing services in Islamabad and across Pakistan. It designs, installs, tests and repairs water supply, drainage, sewerage, pumps, tanks and hot water systems for houses, apartments, offices, plazas, hospitals, schools and factories. The work is planned together with HVAC, electrical and fire fighting, so pipes do not clash with other services.',
			'Last updated: 15 December 2026' => 'Last updated: 28 December 2026',
			'"serviceType": "Plumbing and water systems"' => '"serviceType": ["Plumbing installation", "Drainage and sewerage", "Water pumps and booster systems", "Water tanks", "Hot water systems", "Leak detection and repair"]',
		),
		'sections' => array(
			'MEP Plumbing Contractor Or Separate Plumber?' => array(
				'heading' => 'What Is Causing Your Plumbing Problem?',
				'intro'   => 'Find what you see in the first column. The same sign can have more than one cause, so confirm it on site before you replace anything.',
				'table'   => array(
					array( 'What you see', 'Likely cause', 'What to do first' ),
					array( 'Weak water on the upper floors', 'Roof tank is too low, or pipes are narrow or blocked', 'Measure the pressure, then look at a <a href="/water-booster-pump-systems/">booster pump</a>' ),
					array( 'Weak water at one tap only', 'Blocked tap filter or a half closed valve', 'Clean the filter and open the valve fully' ),
					array( 'Pump starts and stops again and again', 'A leak, or a fault in the pressure tank or switch', 'Close all taps and see if the pump still starts' ),
					array( 'Tank empties when nobody uses water', 'Leaking flush tank or a hidden pipe leak', 'Check each flush, then test the lines' ),
					array( 'Slow drains or a bad smell', 'Blockage, dry floor trap, or poor slope or vent', 'Pour water into unused floor drains, then clear the line' ),
					array( 'Damp patch on a wall or ceiling', 'Pipe leak, or failed waterproofing', 'Pressure test the pipes before breaking tiles' ),
				),
			),
			'Plumbing Services: Common Questions' => array(
				'heading' => 'Plumbing Questions From Homes And Building Owners',
				'intro'   => 'Short answers to read before you call a plumber or a contractor.',
				'faqs'    => array(
					'Should I call a plumber or a plumbing company?' => 'For one tap, a flush or a small blockage, a local plumber is usually enough. Call a company when the job needs design, pumps, tanks, new drainage or work on several floors. To check whether MESPL can take your job, send photos and your location <a href="https://wa.me/923395151055">on WhatsApp</a>.',
					'Why is the water pressure low on my top floor?' => 'Water from a roof tank gets its pressure from height. The top floor is closest to the tank, so it gets the least. Narrow pipes, too many bends and half closed valves make it worse. The usual fixes are a pressure booster pump, a higher tank or larger pipes, chosen after a pressure check.',
					'What does plumbing for a new house or building include?' => 'It includes the underground and roof tanks, the pump, hot and cold water pipes, drainage and vent pipes, rainwater pipes, the sewer connection and the fixtures. Pipes inside walls and floors must be pressure tested before plaster and tiles cover them. Ask for drawings that show where the pipes run.',
					'Which pipes are used for water and drainage?' => 'PPR pipe is widely used in Pakistan for hot and cold water, with joints welded by heat. uPVC pipe is common for drainage, sewerage and rainwater. The pressure rating and wall thickness matter as much as the brand, so have the pipe class written in the quotation.',
					'How is a hidden water leak found?' => 'First close every tap and watch the water meter or the tank level. Then each line is closed off and pressure tested, which shows whether the hot, cold or drainage side is leaking. Damp readings on the wall narrow down the place, so fewer tiles are broken. If the pipes hold pressure, check the <a href="/waterproofing-services/">waterproofing</a>.',
					'What if there is no sewer line near my building?' => 'A septic tank is the usual answer. It holds the solids and lets the liquid pass to a soakage pit or another approved outlet. Its size depends on the number of people. Keep it well away from any water bore and underground water tank, and leave access for emptying. Check the rules of your housing society first.',
				),
			),
		),
	),
	);
}
