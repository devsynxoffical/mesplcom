<?php
/**
 * Extra section for each /locations/<city>/ page: page slug => heading, then question => answer.
 * General engineering guidance only. Do not add projects, clients or prices here unless the company confirms them.
 */

function mespl_seo_cities() {
	return array(
		'rawalpindi'   => array(
			'heading' => 'Planning Building Work In Rawalpindi',
			'items'   => array(
				'Does an older Rawalpindi building need rewiring before solar or new ACs?' =>
					'Often, yes. Wiring in older parts of the city, such as Saddar, was usually sized for lights and fans, not for several ACs or a solar inverter. Have the cables, distribution board and earthing tested first. See our <a href="/locations/rawalpindi/electrician/">electrical services in Rawalpindi</a>.',
				'When should you waterproof a roof in Rawalpindi?' =>
					'Before the monsoon, in dry weather. Rawalpindi gets heavy rain in July and August, and most systems need a dry slab to bond. Correct the roof slope and repair cracks first, then apply the membrane or coating. Our <a href="/roof-waterproofing-methods-cost/">roof waterproofing guide</a> compares the methods.',
				'Should you waterproof before the solar panels go up?' =>
					'Yes. Once the mounting structure is fixed, large parts of the roof are hard to reach. Doing the waterproofing first also lets the installer seal around each base plate properly, so one job does not damage the other.',
				'Which AC system suits a plaza or office in Rawalpindi?' =>
					'Split ACs suit small offices with a few rooms. For a plaza or a full office floor, a VRF system usually needs less outdoor space and controls each zone separately. Compare both in <a href="/vrf-vs-split-ac-offices/">VRF vs split AC for offices</a>.',
			),
		),
		'peshawar'     => array(
			'heading' => 'Engineering For Peshawar Homes, Shops And Offices',
			'items'   => array(
				'How do you size backup power for long outages in Peshawar?' =>
					'Start from hours, not only watts. List what must stay on, add up the load, then multiply by the longest outage you expect. That figure sets the battery size. Our <a href="/ups-battery-backup-calculator/">UPS battery backup calculator</a> does the arithmetic for you.',
				'Can a battery system run ACs through a Peshawar summer outage?' =>
					'It can run an inverter AC for a limited time, but the battery bank becomes large and costly. For several ACs over many hours, a generator, or solar with a generator behind it, is usually more practical. See <a href="/ups-vs-inverter-load-shedding/">UPS vs inverter for load shedding</a>.',
				'How do you keep a top-floor office in Peshawar cool?' =>
					'Reduce the heat before adding AC capacity. An insulated or reflective roof, shaded west-facing glass and sealed ducts all cut the cooling load. A smaller system can then hold the temperature. Our <a href="/hvac-solutions/">HVAC team</a> works this out in the load calculation.',
				'What fire safety does a market or plaza need?' =>
					'Crowded markets need early warning and water on every floor: smoke and heat detection, call points, hose reels, and sprinklers or hydrants depending on height and area. The approving authority sets the exact requirement. Start with our <a href="/fire-fighting-systems-buildings-guide/">fire fighting guide for buildings</a>.',
			),
		),
		'faisalabad'   => array(
			'heading' => 'MEP And Fire Safety For Faisalabad Factories',
			'items'   => array(
				'Why does a textile unit need a proper fire system?' =>
					'Cotton, yarn and fabric burn quickly, and lint collects on ducts, lights and machines. A textile unit usually needs hydrants, hose reels, detection and often sprinklers, together with regular lint removal. Our <a href="/fire-hydrant-system-guide/">fire hydrant system guide</a> explains how the pumps, tank and pipework fit together.',
				'How should a factory hall in Faisalabad be ventilated?' =>
					'Move the heat out at high level and bring fresh air in low, so the air crosses the working area. Machines, people and a hot roof all add heat, so fan sizes should come from a calculation, not a rule of thumb. See <a href="/ac-ducting-ventilation/">AC ducting and ventilation</a>.',
				'How do you choose a generator for a mill or power-loom unit?' =>
					'Size it on running load plus the largest motor starting, because motors draw far more current for a few seconds as they start. Starting them in sequence allows a smaller set. The <a href="/generator-size-calculator-kva/">generator size calculator</a> gives a first estimate in kVA.',
				'Is VRF or a chiller better for a large factory building?' =>
					'A chiller usually suits very large buildings and process cooling, while VRF suits offices and zones that run at different hours. Many factories use both: a chiller for production and VRF for the office block. Read <a href="/chiller-vs-vrf/">chiller vs VRF</a>.',
			),
		),
		'sargodha'     => array(
			'heading' => 'Pumps, Power And Buildings In Sargodha',
			'items'   => array(
				'How much solar does a tube well in Sargodha need?' =>
					'As a guide, a 5 HP pump needs about 5 to 6 kW of panels, a 10 HP pump about 10 to 11 kW, and a 20 HP pump about 20 to 22 kW. Water depth and daily pumping hours change the final figure. Details are in our <a href="/solar-tube-well-farmers-punjab/">solar tube well guide</a>.',
				'What does a citrus packing or cold storage unit need?' =>
					'Steady power comes first, because stored fruit warms up during an outage. Plan the cooling load, an automatic changeover and a generator together. An <a href="/generator-changeover-switch-ats/">automatic transfer switch</a> starts the backup supply without waiting for an operator.',
				'Does solar make sense for a pump used only in season?' =>
					'It depends on what the panels do for the rest of the year. If the same array can also supply a house, a packing shed or a second pump, the investment works all year. Ask for the design to include that second use from the start.',
				'How do you protect pump motors and wiring on a farm?' =>
					'Use a starter with overload and phase-failure protection, proper earthing, and a weatherproof panel fixed above ground level. Low voltage and a missing phase are common causes of burnt motors. Our <a href="/electrical-contractor-services/">electrical team</a> can check an existing installation.',
			),
		),
		'chakwal'      => array(
			'heading' => 'Water, Slopes And Power In Chakwal',
			'items'   => array(
				'How do you get steady water pressure in a Chakwal home?' =>
					'Where water comes from a well or bore, size the underground tank, the overhead tank and the pump together. A booster pump then keeps the pressure even on the upper floor. See <a href="/water-booster-pump-systems/">water booster pump systems</a>.',
				'Which foundation suits the uneven ground around Chakwal?' =>
					'The Potohar plateau has gullies, slopes and filled ground, so two plots on one road can behave differently. A soil test should decide between a simple footing, a raft and piles. Our guide to <a href="/pile-foundation-vs-raft-foundation/">pile vs raft foundations</a> explains the choice.',
				'Can a solar pump store water instead of using batteries?' =>
					'Yes, and it is usually cheaper. Pump into a raised tank or lined pond while the sun is strong, then irrigate or water livestock by gravity in the evening. The stored water does the job of a battery.',
				'What should a farmhouse outside Chakwal city plan for?' =>
					'Plan water, power and drainage before finishing work starts: a pump and tank, backup power, earthing, a septic system and a route for cables from the meter. Adding these later means breaking new floors. Follow the order in <a href="/house-construction-stages-pakistan/">house construction stages</a>.',
			),
		),
		'abbottabad'   => array(
			'heading' => 'Building Services For Abbottabad\'s Climate',
			'items'   => array(
				'Do Abbottabad buildings need heating as well as cooling?' =>
					'Yes. Winters are cold enough that heating matters as much as summer cooling. Inverter heat pumps and VRF systems do both with one set of equipment, which is useful for schools, clinics and offices. See <a href="/how-does-a-vrf-system-work/">how a VRF system works</a>.',
				'How do you keep basements and retaining walls dry on a slope?' =>
					'Drain the water before it reaches the wall. On a hillside, rainwater moves through the soil and presses against anything below ground, so drainage behind the wall matters as much as the membrane. Read about <a href="/basement-waterproofing-leaks-fixes/">basement leaks and fixes</a>.',
				'What does a school in Abbottabad need from its MEP design?' =>
					'Safe wiring, fresh air in closed winter classrooms, enough water storage, fire alarms with clear exits, and backup power for lights and internet. Designing these together avoids later clashes. Our <a href="/mep-services/">MEP services</a> cover all of them.',
				'Which electricity company supplies Abbottabad?' =>
					'HAZECO. It took over Abbottabad and the rest of the Hazara region from PESCO in July 2025, so new solar and load applications go to HAZECO. The name on your latest bill confirms it.',
			),
		),
		'mansehra'     => array(
			'heading' => 'Hotels, Homes And Hillside Sites In Mansehra',
			'items'   => array(
				'What should a hotel or guest house in Mansehra plan first?' =>
					'Hot water, backup power and fire safety. Guests notice the first two every day, and the third protects lives. Work out the peak load for a full house in season, then size the water heating, pumps and backup around it. See our <a href="/mep-services/">MEP services</a>.',
				'Do buildings in Mansehra need earthquake-resistant design?' =>
					'Yes. The district was badly hit by the 2005 earthquake. Structural design should follow the seismic provisions of the Building Code of Pakistan, with proper column ties, continuous beams and foundations matched to the soil. Site supervision matters as much as the drawings. See <a href="/civil-engineering-services/">civil engineering services</a>.',
				'How do you stop roofs and terraces leaking in the hills?' =>
					'Give the roof enough slope and clear outlets, then waterproof it. Long wet spells find every flat spot and unsealed joint. Turn the membrane up the parapet walls and seal around pipes and structure bases. Compare options in the <a href="/roof-waterproofing-methods-cost/">roof waterproofing guide</a>.',
				'Which electricity company supplies Mansehra?' =>
					'HAZECO, which took over the Hazara region from PESCO in July 2025. Load extensions and solar connections in Mansehra are now handled there. Check the name on your latest bill before you apply.',
			),
		),
		'mirpur'       => array(
			'heading' => 'Building And Upgrading Homes In Mirpur',
			'items'   => array(
				'Which cooling system suits a large house in Mirpur?' =>
					'With five or six rooms or more, compare a VRF system with separate split ACs. VRF uses fewer outdoor units and cools only the rooms in use, but costs more to install. Splits are simpler to repair one at a time. The <a href="/hvac-system-types/">HVAC system types guide</a> sets out the differences.',
				'How can overseas owners manage a building project in Mirpur?' =>
					'Put the control on paper. Agree the drawings, a bill of quantities and stage payments before work starts, then release each payment only against photos, test results and an engineer\'s report. Our <a href="/how-to-choose-construction-company-pakistan/">checklist for choosing a construction company</a> covers what to ask.',
				'How do you protect a house that stays empty for months?' =>
					'Fit CCTV and an alarm that you can view by phone, with their own small UPS so they work in an outage. Isolate the water supply and unneeded circuits before leaving. See <a href="/cctv-packages-4-8-16-cameras/">CCTV packages for 4, 8 or 16 cameras</a>.',
				'Do Mirpur buildings need seismic design?' =>
					'Yes. A damaging earthquake struck the Mirpur area in September 2019. New buildings, and extra floors on old ones, should be checked by a structural engineer under the Building Code of Pakistan before work begins.',
			),
		),
		'muzaffarabad' => array(
			'heading' => 'Building Safely In Muzaffarabad',
			'items'   => array(
				'What makes construction in Muzaffarabad different?' =>
					'Earthquake risk and steep ground. The city was close to the centre of the 2005 earthquake, and the building code that followed raised the area to the highest seismic zone. Structure, foundation and slope stability should be designed together. See <a href="/civil-engineering-services/">civil engineering services</a>.',
				'How do you build on a steep plot?' =>
					'Start with a soil investigation and a drainage plan. Retaining walls need weep holes and a gravel layer so water does not build up behind them, and foundations should rest on firm ground, not on loose fill. Weak ground may need <a href="/rcc-pile-foundation-works/">RCC pile foundations</a>.',
				'Should pipes, ducts and equipment be braced for earthquakes?' =>
					'Yes. Water tanks, generators, batteries, fire pipes and ducts can break loose even when the structure survives. Anchor heavy equipment and brace long pipe runs. This is best settled at the drawing stage, as explained in <a href="/mep-coordination-shop-drawings/">MEP coordination</a>.',
				'Is a generator or a battery system better for an office here?' =>
					'Use a battery system for short, frequent cuts and quiet running, and a generator for long outages or heavy loads. Many offices need both, with the battery carrying computers while the generator starts. Compare <a href="/online-ups-vs-offline-ups/">online and offline UPS</a> before choosing.',
			),
		),
		'rawalakot'    => array(
			'heading' => 'Designing For Cold And Snow In Rawalakot',
			'items'   => array(
				'How do you stop water pipes freezing in Rawalakot?' =>
					'Keep pipes inside the insulated part of the building, insulate any exposed length, and slope lines so they can be drained when the house is empty. Roof tanks need insulation too. This is far cheaper during construction than after a burst. See <a href="/plumbing-services/">plumbing services</a>.',
				'Which roof works best where snow falls?' =>
					'A pitched roof sheds snow, while a flat roof has to carry it. If you prefer a flat slab, design it for the snow load, give it a good slope and waterproof it before winter. Meltwater that refreezes will open small cracks.',
				'What is the most practical heating for a hotel or home?' =>
					'Insulate first, because every system costs less to run in a tight building. Inverter heat pumps heat efficiently, though their output falls in freezing weather, so size them on winter figures and keep a backup. Our <a href="/hvac-solutions/">HVAC team</a> can compare the options.',
				'Will a diesel generator start in a Rawalakot winter?' =>
					'It will if it is prepared. Use the oil grade the manufacturer gives for low temperatures, keep the battery charged and warm, and fit a coolant heater if starts are difficult. Add these to your <a href="/diesel-generator-maintenance-checklist/">generator maintenance checklist</a>.',
			),
		),
		'gilgit'       => array(
			'heading' => 'Engineering For Gilgit\'s Winters And Distances',
			'items'   => array(
				'What panel tilt works best in Gilgit?' =>
					'Around 45 to 50 degrees for winter output. That captures the low sun when power is most needed, and helps snow slide off. The full design notes are in our guide to <a href="/solar-gilgit-northern-areas-snow-cold/">solar in Gilgit and the northern areas</a>.',
				'How should a hotel in Gilgit plan its power?' =>
					'Split the load into three groups: must run, can wait, and summer only. Solar with batteries carries the first group, a generator covers long cloudy spells, and heavy loads run in daylight. This keeps both the battery bank and the fuel bill smaller.',
				'How do you plan a project when materials travel so far?' =>
					'Fix the design and order the full list early. A missing breaker or fitting can stop work for days when it has to come by road, and winter closures add delay. A complete bill of quantities and approved <a href="/mep-coordination-shop-drawings/">shop drawings</a> prevent most of this.',
				'What should buildings in Gilgit have for the cold?' =>
					'Insulated walls and roof, double glazing where possible, protected water lines and safe heating with fresh air. Closed rooms with gas or wood heaters need ventilation and a carbon monoxide alarm. See <a href="/ventilation-systems-basements-parking-kitchens/">ventilation systems</a> for the basics.',
			),
		),
	);
}
