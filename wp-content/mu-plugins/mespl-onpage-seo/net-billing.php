<?php
/**
 * Corrects net metering wording. NEPRA's Prosumer Regulations 2026 (SRO 251(I)/2026, 9 Feb 2026) moved new
 * connections to net billing. Current text => new text; text that no longer matches is left alone.
 *
 * Checked 24 Dec 2026: exports bought at the national average energy purchase price (Rs 8.13 in NEPRA's Q3 2026
 * decision), capacity limited to sanctioned load, DISCO-only approval up to 25 kW (SRO 1330(I)/2026).
 */

function mespl_seo_net_billing() {
	return array(
		// Net metering guide.
		'Net Metering in Pakistan: Process, Documents, DISCOs | MESPL' => 'Net Metering in Pakistan: 2026 Net Billing Rules | MESPL',
		'Net metering in Pakistan explained: how it works, which electricity company to apply to, the documents needed and the process step by step.' => 'Net metering in Pakistan became net billing in February 2026. See how exported solar units are paid, who can apply, the documents and the process.',
		'Net Metering in Pakistan: Process, Documents and Your Electricity Company' => 'Net Metering in Pakistan: New Net Billing Rules, Process and Documents',
		'Last updated: 2 December 2026' => 'Last updated: 24 December 2026',
		'Net metering in Pakistan lets a home or business with a grid-connected solar system send its extra units to the grid and have them counted against the units it takes from the grid. It is regulated by NEPRA, and you apply through your local electricity distribution company (DISCO).' => 'Net metering in Pakistan was replaced by net billing for new connections on 9 February 2026. Your solar system still sends extra units to the grid, but they are no longer swapped one for one. Your electricity company buys them at a lower rate and charges you the normal tariff for the units you take. NEPRA sets the rules, and you apply through your local distribution company (DISCO).',
		'Net metering suits connections that produce more solar power during the day than they use at that moment.' => 'Net billing suits connections that use most of their solar power during the day and export only a small surplus.',
		'Who Is Net Metering For?'      => 'Who Is Net Billing For?',
		'How Does Net Metering Work?'   => 'How Does Net Billing Work?',
		'The rules, including how exported units are valued, have been revised in recent years and may change again. MESPL confirms them for your connection during the site survey.' => 'These are the rules for new connections since February 2026. Agreements signed earlier under net metering generally keep their terms until they expire. MESPL confirms the position for your connection during the site survey.',
		'Your bill is based on imported and exported units, under the rules in force for your connection.' => 'You pay the normal tariff for units you import. Units you export are credited at the lower purchase price, and any surplus is carried to the next bill or paid out quarterly.',
		'What Is The Net Metering Process, Step By Step?' => 'What Is The Net Billing Process, Step By Step?',
		'Which Documents Are Needed For Net Metering?' => 'Which Documents Are Needed For Net Billing?',
		'Ask your installer whether they are certified by the Alternative Energy Development Board (AEDB), which net metering applications require.' => 'Ask your installer for their current certification, and confirm with your DISCO what it accepts. The system cannot be larger than your sanctioned load.',
		"The DISCO's net metering application form" => "The DISCO's net billing application form",
		'Net Metering Or A Hybrid System: Which Is Right For You?' => 'On-Grid Or Hybrid: Which Is Right Under Net Billing?',
		'Net metering suits homes and businesses that use most of their power during the day and want the lowest bills.' => 'An on-grid system suits homes and businesses that use most of their power during the day. If you use more at night, a battery is worth pricing, because a unit you store and use saves more than a unit you export.',
		'and many hybrid inverters also work with net metering.' => 'and many hybrid inverters can also export under net billing.',
		'What is net metering?'          => 'What is the difference between net metering and net billing?',
		'Net metering is an arrangement in which a home or business with a grid-connected solar system sends its surplus electricity to the grid through a two-way meter. The exported units are counted against the units taken from the grid, under the rules in force for that connection.' => 'Under net metering, each unit you exported was set against a unit you imported. Under net billing, the two are priced separately: you pay the normal tariff for imports, and the electricity company buys your exports at a lower rate. New connections in Pakistan have been on net billing since 9 February 2026.',
		'Who approves net metering in Pakistan?' => 'Who approves net billing in Pakistan?',
		'NEPRA sets the rules for net metering.' => 'NEPRA sets the rules, and since August 2026 systems of 25 kW or less are approved by the electricity company without separate NEPRA approval.',
		'What documents are needed for net metering?' => 'What documents are needed for net billing?',
		'Do I need a special meter for net metering?' => 'Do I need a special meter for net billing?',
		'Net metering needs a bi-directional meter' => 'Net billing needs a bi-directional meter',
		'Does a net-metered solar system work during load shedding?' => 'Does an on-grid solar system work during load shedding?',
		'How are exported units valued?' => 'What is the net billing rate for exported units?',
		'The way exported units are valued is set by the regulator and has been revised in recent years, and it may change again. MESPL confirms the rules that apply to your connection during the site survey, before recommending a system size.' => 'Exported units are bought at the national average energy purchase price, which was Rs 8.13 per unit in the NEPRA decision for the third quarter of 2026. It is revised from time to time and is well below the price of a unit you buy, so check the current figure before deciding the system size.',
		'Can MESPL help with a net metering application?' => 'Can MESPL help with a net billing application?',
		'net-metering-ready solar systems' => 'grid-export-ready solar systems',

		'You do not buy it separately.' => 'Ask the company for the meter and connection charges before you apply.',
		'Homes with daytime solar surplus' => 'Homes that use most of their power in the day',

		// City pages: shared paragraph and individual answers.
		'Rules are set by NEPRA and can change; MESPL checks them before you apply.' => 'New connections have been on net billing since February 2026: exported units are bought at a lower rate than the units you buy. MESPL checks the current NEPRA rules before you apply.',
		'Where the main goal is a lower bill, an on-grid system with IESCO net metering gives the fastest payback.' => 'Where the main goal is a lower bill, an on-grid system sized to daytime use usually gives the fastest payback, because IESCO now buys exported units at a lower rate.',
		'If your main goal is a lower bill, an on-grid system with IESCO net metering gives the fastest payback.' => 'If your main goal is a lower bill, an on-grid system sized to daytime use usually gives the fastest payback, because IESCO now buys exported units at a lower rate.',
		'so the same net metering process as Islamabad and Rawalpindi applies.' => 'so the same net billing process as Islamabad and Rawalpindi applies.',
		'Is Chakwal covered by IESCO net metering?' => 'Is Chakwal covered by IESCO net billing?',
		'so net metering applications follow the IESCO process.' => 'so net billing applications follow the IESCO process.',
		'Which electricity company handles net metering in Abbottabad?' => 'Which electricity company handles net billing in Abbottabad?',
		'How Does Net Metering With IESCO Work?' => 'How Does Net Billing With IESCO Work?',
		'How Does Net Metering With FESCO Work?' => 'How Does Net Billing With FESCO Work?',
		'How does net metering work with FESCO?' => 'How does net billing work with FESCO?',
		'In Faisalabad, net metering applications go to FESCO.' => 'In Faisalabad, net billing applications go to FESCO.',
		'How Does Net Metering With LESCO Work?' => 'How Does Net Billing With LESCO Work?',
		'How Does Net Metering With K-Electric Work?' => 'How Does Net Billing With K-Electric Work?',
		'On-grid, hybrid and net metering with IESCO' => 'On-grid, hybrid and net billing with IESCO',
		'How does net metering work with K-Electric?' => 'How does net billing work with K-Electric?',
		'In Karachi, net metering applications go to K-Electric rather than a government DISCO.' => 'In Karachi, net billing applications go to K-Electric rather than a government DISCO.',
		'so MESPL checks the current rules first.' => 'so MESPL confirms them before you apply. New connections have been on net billing since February 2026.',
		'net metering applications follow K-Electric’s own process.' => 'net billing applications follow K-Electric’s own process.',
		'How does net metering work with LESCO?' => 'How does net billing work with LESCO?',
		'In Lahore, net metering applications go to LESCO.' => 'In Lahore, net billing applications go to LESCO.',
		'so MESPL checks them first.'    => 'so MESPL confirms them before you apply. New connections have been on net billing since February 2026.',
		'On-grid systems with IESCO net metering offset the AC’s units,' => 'On-grid systems power the AC directly during the day,',

		// Solar system size calculator.
		'With net metering, covering most of your daytime and yearly units is common.' => 'Under net billing, exported units earn much less than the units you buy cost, so size the system mainly for your daytime use.',
		'Owners applying for net metering' => 'Owners applying for net billing',

		// Other solar pages and guides.
		'Can a commercial solar system use net metering?' => 'Can a commercial solar system use net billing?',
		'Net metering where suitable'   => 'Net billing where suitable',
		'helps prepare the net metering application where it suits the connection.' => 'helps prepare the net billing application where it suits the connection.',
		'Can MESPL help with net metering?' => 'Can MESPL help with net metering or net billing?',
		'can send extra units to the grid through net metering, but' => 'can send extra units to the grid under net billing, but',
		'AEDB certification for net metering.' => 'Current installer certification.',
		'Ask whether the installer is certified by the Alternative Energy Development Board, which net metering applications require.' => 'Ask for the installer’s certificate and check with your electricity company that it is accepted for grid-connected systems.',
		'Do I need an AEDB-certified installer?' => 'Do I need a certified solar installer?',
		'For net metering, yes. Ask the installer for their AEDB certificate before you sign.' => 'For a grid-connected system, yes. Ask for the installer’s current certificate and check with your electricity company that it is accepted before you sign.',
		'Extra units go to the grid through net metering, and at night you use grid power as normal.' => 'Extra units are sold to the grid under net billing, and at night you use grid power as normal.',
		'Is net metering possible with a hybrid system?' => 'Can a hybrid system export to the grid?',
		'and the net metering application is completed with your electricity company.' => 'and the net billing application is completed with your electricity company.',
		'sizes each one from the real load and roof space, and helps with net metering.' => 'sizes each one from the real load and roof space, and helps with net billing applications.',
		'installs and commissions the system, helps with net metering, and' => 'installs and commissions the system, helps with the net billing application, and',
		'Does MESPL help with net metering?' => 'Does MESPL help with net metering or net billing?',
		'Net metering application support where needed' => 'Net billing application support where needed',
		'export extra units through net metering. Hybrid' => 'export extra units under net billing. Hybrid',
		'and can still use net metering.' => 'and can still export under net billing.',
		'helps with the net metering application to your' => 'helps with the net billing application to your',
		'How Does Net Metering Work For Businesses?' => 'How Does Net Billing Work For Businesses?',
		'The sanctioned load and the rules of the distribution company for net metering.' => 'The sanctioned load, which is the limit for system size, and the net billing rules of the distribution company.',
		'without exporting more than the net metering rules allow.' => 'without relying on exports, which earn less than the units you use yourself.',
		'In Pakistan most commercial systems are on-grid with net metering,' => 'In Pakistan most commercial systems are on-grid,',
		'The net metering application with the distribution company can take longer,' => 'The net billing application with the distribution company can take longer,',
		'Net metering lets a building export extra solar units to the grid and offset them against units it imports.' => 'Net billing lets a building sell extra solar units to the grid at a set rate, while it pays the normal tariff for units it imports. It replaced net metering for new connections in February 2026.',
		'extra units can be exported under net metering.' => 'extra units can be exported under net billing.',
		'an on-grid system with net metering gives the fastest payback.' => 'an on-grid system sized to your daytime use usually gives the fastest payback.',
		'With net metering, a slightly larger system can pay off, but without it, power you cannot use or store is wasted.' => 'Under net billing, exported units earn much less than the units you buy cost, so extra panels pay back slowly.',
	);
}
