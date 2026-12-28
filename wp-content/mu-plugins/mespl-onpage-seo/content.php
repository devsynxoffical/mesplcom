<?php
/**
 * The wording used by transform.php. Edit text here.
 */

/** Page slug => where to send visitors. Remove a line to bring the page back. */
function mespl_seo_redirects() {
	return array(
		'team-members' => '/about-us/',    // Theme demo people.
		'our-products' => '/our-services/', // Empty page.
	);
}

function mespl_seo_categories() {
	return array(
		'construction'        => array(
			'title'       => 'Construction Guides for Pakistan: Cost and Stages | MESPL',
			'description' => 'Construction guides for Pakistan: cost per square foot, house construction stages, grey structure vs finishing, concrete curing and foundation types.',
		),
		'solar-energy'        => array( 'title' => 'Solar Energy Guides for Pakistan | MESPL' ),
		'generators-and-ups'  => array( 'title' => 'Generator and UPS Guides for Pakistan | MESPL' ),
		'security'            => array( 'title' => 'CCTV and Security System Guides | MESPL' ),
		'engineering-mep'     => array( 'title' => 'MEP, HVAC and Fire Safety Guides | MESPL' ),
	);
}

/** Page slug => links to add under "Related pages". */
function mespl_seo_related() {
	return array(
		'hvac-system-types'                     => array( '/ac-ducting-types-sizing-mistakes/' => 'AC ducting types and sizing' ),
		'vrf-vs-split-ac-offices'               => array( '/how-does-a-vrf-system-work/' => 'How a VRF system works' ),
		'roof-waterproofing-methods-cost'       => array( '/basement-waterproofing-leaks-fixes/' => 'Basement waterproofing: causes and fixes' ),
		'fire-fighting-systems-buildings-guide' => array( '/conventional-vs-addressable-fire-alarm-system/' => 'Conventional vs addressable fire alarm systems' ),
		'fire-hydrant-system-guide'             => array( '/fire-sprinkler-system-types/' => 'Types of fire sprinkler system' ),
		'solar-karachi-humid-salty-air'         => array( '/solar-panel-prices-karachi-vs-lahore/' => 'Solar panel prices in Karachi and Lahore' ),
		'how-to-choose-solar-company-pakistan'  => array(
			'/solar-panel-prices-karachi-vs-lahore/'     => 'Solar panel prices in Karachi and Lahore',
			'/solar-for-factories-commercial-buildings/' => 'Solar for factories and commercial buildings',
		),
	);
}

/**
 * Page slug => current H2 => new H2, plus an optional introduction.
 * 'starts' is how the current introduction begins; if it no longer matches, it is left alone.
 */
function mespl_seo_articles() {
	return array(
		'it-smart-security-solutions'              => array(
			'headings' => array(
				'IT Infrastructure'   => 'What Does Our IT Infrastructure Service Include?',
				'CCTV Camera Prices and Smart Security Solutions in Pakistan' => 'What Do Our CCTV and Smart Security Services Include?',
				'Building Automation' => 'How Does Our Building Automation Work?',
			),
		),
		'ups-vs-inverter-load-shedding'            => array(
			'headings' => array(
				'The three options' => 'What are the three types of UPS and inverter?',
				'How to choose'     => 'Which one should you buy for load shedding?',
				'Sizing in brief'   => 'What size UPS or inverter do you need?',
			),
		),
		'how-to-choose-construction-company-pakistan' => array(
			'headings' => array(
				'10 Checks Before You Hire A Construction Company' => 'What Should You Check Before Hiring A Construction Company?',
				'Lump Sum, Item Rate Or Labor Only' => 'Lump Sum, Item Rate Or Labor Only: Which Contract Suits You?',
				'How To Compare Quotations'         => 'How Do You Compare Construction Quotations?',
				'Red Flags'                         => 'What Are The Red Flags When Hiring A Construction Company?',
			),
		),
		'lithium-vs-tubular-battery-solar'         => array(
			'intro'    => array(
				'starts' => 'The battery is often the most expensive part',
				'text'   => 'For most solar systems in Pakistan, a lithium (LiFePO4) battery is the better long-term choice: it gives more usable capacity, lasts many more charge cycles and needs no maintenance. A tubular lead-acid battery costs less upfront. The battery is often the most expensive part of a hybrid solar or UPS system, so compare the price per usable kWh, not the price per battery.',
			),
			'headings' => array(
				'Side-by-side comparison'              => 'What is the difference between lithium and tubular batteries?',
				'Compare cost per usable unit, not sticker price' => 'Which battery costs less over its life?',
				'When tubular still makes sense'       => 'When does a tubular battery still make sense?',
				'Things to check before buying lithium' => 'What should you check before buying a lithium battery?',
			),
		),
		'fire-fighting-systems-buildings-guide'    => array(
			'headings' => array(
				'The main fire fighting systems' => 'What are the main fire fighting systems?',
				'What decides the requirements'  => 'What decides which fire fighting system a building needs?',
				'Testing and maintenance'        => 'How are fire fighting systems tested and maintained?',
			),
		),
		'roof-waterproofing-methods-cost'          => array(
			'headings' => array(
				'Roof Waterproofing Methods Compared' => 'Which Roof Waterproofing Methods Are Used In Pakistan?',
				'Why Flat Roofs Leak'                 => 'Why Do Flat Roofs Leak?',
				'Steps In A Proper Roof Waterproofing Job' => 'What Are The Steps In A Proper Roof Waterproofing Job?',
				'What Decides The Cost'               => 'What Decides The Cost Of Roof Waterproofing?',
				'When To Waterproof A Roof'           => 'When Should You Waterproof A Roof?',
			),
		),
		'fire-hydrant-system-guide'                => array(
			'headings' => array(
				'Main Parts Of A Fire Hydrant System' => 'What Are The Main Parts Of A Fire Hydrant System?',
				'How A Fire Hydrant System Works'     => 'How Does A Fire Hydrant System Work?',
				'How The System Is Designed'          => 'How Is A Fire Hydrant System Designed?',
				'What Decides The Cost'               => 'What Decides The Cost Of A Fire Hydrant System?',
			),
		),
		'solar-panel-prices-karachi-vs-lahore'     => array(
			'intro'    => array(
				'starts' => 'Why is there a solar panel price difference',
				'text'   => 'Solar panel prices differ between Karachi and Lahore mainly because most panels are imported through Karachi, so transport to other cities adds cost. Stock levels and local demand also move the price, sometimes even between two dealers in the same city. These are the main reasons, and how to compare quotes fairly.',
			),
			'headings' => array(
				'Why there is a solar panel price difference in Karachi and Lahore' => 'Why is there a solar panel price difference between Karachi and Lahore?',
				'How to compare quotes fairly' => 'How do you compare solar panel quotes fairly?',
			),
		),
		'how-to-choose-solar-company-pakistan'     => array(
			'intro'    => array(
				'starts' => 'Looking for the best solar company in Pakistan?',
				'text'   => 'The best solar company in Pakistan for your home is one that surveys your site first, then gives you a written, itemized quote with brands and models. A solar system should run for 25 years, so the company that installs it matters as much as the panels. Use these ten checks before you sign.',
			),
			'headings' => array(
				'Red flags when looking for the best solar company in Pakistan' => 'What are the red flags when choosing a solar company in Pakistan?',
			),
		),
		'solar-gilgit-northern-areas-snow-cold'    => array(
			'headings' => array(
				'1. Tilt the panels for winter'           => '1. What panel tilt works best in winter?',
				'2. Design the structure for snow and wind' => '2. How should the structure handle snow and wind?',
				'3. Size the inverter for cold mornings'  => '3. Why do cold mornings affect inverter sizing?',
				'4. Keep batteries warm'                  => '4. How do you protect batteries from the cold?',
				'5. Size a solar system in Gilgit for winter, not summer' => '5. Should you size a solar system in Gilgit for winter or summer?',
			),
		),
		'solar-karachi-humid-salty-air'            => array(
			'headings' => array(
				'Mounting structure'                 => "Which mounting structure suits Karachi's salty air?",
				"Solar panels for Karachi's climate" => "Which solar panels suit Karachi's climate?",
				'Inverter, wiring and protection'    => 'How should the inverter and wiring be protected?',
				'Maintenance checklist for Karachi'  => 'What maintenance does a solar system in Karachi need?',
			),
		),
		'solar-panel-cleaning-dusty-cities'        => array(
			'intro'    => array(
				'starts' => 'Regular solar panel cleaning matters in Pakistan.',
				'text'   => 'In dusty cities like Lahore and Karachi, solar panels should be cleaned every two to four weeks, and more often in Lahore during winter smog. Dust, smog, salt and bird droppings block sunlight and reduce what your panels produce, so a simple cleaning routine is one of the cheapest ways to keep a solar system at full output.',
			),
			'headings' => array(
				'Suggested cleaning frequency'       => 'How often should solar panels be cleaned?',
				'How to tell when panels need cleaning' => 'How can you tell when panels need cleaning?',
				'Solar panel cleaning: how to do it safely' => 'How do you clean solar panels safely?',
			),
		),
		'solar-tube-well-farmers-punjab'           => array(
			'headings' => array(
				'What decides the cost'           => 'What decides the cost of a solar tube well?',
				'How a system is sized'           => 'How is a solar tube well sized?',
				'Where the savings come from'     => 'Where do the savings come from?',
				'Making the most of solar pumping' => 'How do you get the most from solar pumping?',
			),
		),
	);
}

/**
 * New search titles by page slug, chosen from Search Console queries (28 days to 24 Dec 2026).
 * Applied only while the page still has the "old" title, so a later edit in WordPress wins.
 */
function mespl_seo_titles() {
	return array(
		'faisalabad'                => array(
			'old' => 'Engineering & Solar Company in Faisalabad | MESPL',
			'new' => 'Solar Company in Faisalabad: Solar, MEP & HVAC | MESPL',
		),
		'rawalpindi'                => array(
			'old' => 'Engineering & Solar Company in Rawalpindi | MESPL',
			'new' => 'Solar Company in Rawalpindi: Solar, MEP & HVAC | MESPL',
		),
		'sargodha'                  => array(
			'old' => 'Engineering & Solar Company in Sargodha | MESPL',
			'new' => 'Solar Company in Sargodha: Tube Wells & Homes | MESPL',
		),
		'peshawar'                  => array(
			'old' => 'Engineering & Solar Company in Peshawar | MESPL',
			'new' => 'Solar Company in Peshawar: Hybrid Solar & Backup | MESPL',
		),
		'ups-sales-services'        => array(
			'old' => 'UPS Price in Pakistan: Sales & Installation | MESPL',
			'new' => 'UPS Sales, Installation & Repair in Pakistan | MESPL',
		),
		'hvac-system-types'         => array(
			'old' => 'What Is HVAC? 5 HVAC System Types Compared | MESPL',
			'new' => 'What Is an HVAC System? 5 Types & Units Compared | MESPL',
		),
		'plumbing-services'         => array(
			'old' => 'Plumbing Services in Islamabad & Pakistan | MESPL',
			'new' => 'Plumbing Services in Islamabad: Pumps & Drainage | MESPL',
		),
		'what-are-mep-services'     => array(
			'old' => 'What Are MEP Services? Guide for Pakistan Buildings | MESPL',
			'new' => 'MEP Meaning & Full Form: What Are MEP Services? | MESPL',
		),
		'fire-hydrant-system-guide' => array(
			'old' => 'Fire Hydrant System: Parts, Design & Cost Factors | MESPL',
			'new' => 'What Is a Fire Hydrant System? Parts, Design & Cost | MESPL',
		),
		'waterproofing-services'    => array(
			'old' => 'Roof & Basement Waterproofing Services in Pakistan | MESPL',
			'new' => 'Roof Waterproofing Services in Pakistan | MESPL',
		),
		'what-is-epcc'              => array(
			'old' => 'What Is EPCC? EPCC vs EPC vs Turnkey Explained | MESPL',
			'new' => 'EPCC Full Form & Meaning: EPCC vs EPC Explained | MESPL',
		),
	);
}
