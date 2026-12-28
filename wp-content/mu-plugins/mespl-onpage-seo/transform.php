<?php
/**
 * Applies the fixes to a finished HTML page. No WordPress calls, so it can be tested on saved pages.
 */

/** Returns the fixed page, or the original page untouched if anything goes wrong. */
function mespl_seo_transform( $html, array $context ) {
	if ( ! is_string( $html ) || false === stripos( $html, '</head>' ) ) {
		return $html;
	}
	try {
		$fixed = $html;
		foreach ( array( 'mespl_seo_company_name', 'mespl_seo_topbar_links', 'mespl_seo_schema', 'mespl_seo_archive_h1', 'mespl_seo_category_meta', 'mespl_seo_page_title', 'mespl_seo_share_image', 'mespl_seo_answers', 'mespl_seo_related_links', 'mespl_seo_hide_testimonial', 'mespl_seo_city_section', 'mespl_seo_net_billing_text', 'mespl_seo_page_content', 'mespl_seo_whatsapp_number', 'mespl_seo_blog_font' ) as $step ) {
			$fixed = $step( $fixed, $context );
			if ( ! is_string( $fixed ) || '' === $fixed ) {
				return $html;
			}
		}
		return $fixed;
	} catch ( Throwable $e ) {
		return $html;
	}
}

/** The registered name is Murawat Engineering Services. */
function mespl_seo_company_name( $html ) {
	return preg_replace( '/Marawat(?=(?:\s|%20)+Engineering)/', 'Murawat', $html );
}

/** The top bar still had the theme demo's links. There are no careers or policy pages to point to. */
function mespl_seo_topbar_links( $html, $context ) {
	$html = preg_replace( '~<li\b[^>]*>\s*<a href="https://nauthemes\.com/wp/kriate/[^"]*">(?:Careers|Policy)</a>\s*</li>~', '', $html );
	return preg_replace( '~<a href="https://nauthemes\.com/wp/kriate/contact-us/">Help Desk</a>~', '<a href="' . $context['home_url'] . 'contact-us/">Help Desk</a>', $html );
}

/** Rank Math schema: correct author, and no Article type on pages (they have Service and FAQ schema). */
function mespl_seo_schema( $html, $context ) {
	return preg_replace_callback(
		'~(<script type="application/ld\+json" class="rank-math-schema[^"]*">)(.*?)(</script>)~s',
		function ( $m ) use ( $context ) {
			$data = json_decode( $m[2], true );
			if ( ! is_array( $data ) || empty( $data['@graph'] ) ) {
				return $m[0];
			}
			$graph = array();
			foreach ( $data['@graph'] as $node ) {
				$type = isset( $node['@type'] ) ? $node['@type'] : '';
				if ( 'Article' === $type && $context['is_page'] ) {
					continue;
				}
				if ( 'Person' === $type && isset( $node['name'] ) && 'mesplcom' === $node['name'] ) {
					$node['name'] = 'MESPL Team';
					unset( $node['sameAs'] );
					if ( isset( $node['image']['caption'] ) ) {
						$node['image']['caption'] = 'MESPL Team';
					}
				}
				$graph[] = $node;
			}
			$data['@graph'] = $graph;
			$json           = json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG );
			return $json ? $m[1] . $json . $m[3] : $m[0];
		},
		$html
	);
}

/** Blog and archive titles are H2 in the theme. Make them H1 when the page has none, keeping the H2 look. */
function mespl_seo_archive_h1( $html ) {
	if ( preg_match( '/<h1[\s>]/i', $html ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~<h2((?: class="[^"]*")? itemprop="headline")>(.*?)</h2>~s',
		function ( $m ) {
			// The theme only styles H2 here, so carry its look over (the blog title is larger than archive titles).
			$size = false !== strpos( $m[1], 'class="' ) ? 'clamp(32px,6vw,48px)' : '2.2rem';
			return '<h1' . $m[1] . ' style="color:#fff;font-weight:700;font-size:' . $size . '">' . $m[2] . '</h1>';
		},
		$html,
		1
	);
}

function mespl_seo_category_meta( $html, $context ) {
	$all = mespl_seo_categories();
	if ( empty( $all[ $context['category'] ] ) ) {
		return $html;
	}
	$title = htmlspecialchars( $all[ $context['category'] ]['title'], ENT_QUOTES );
	$html  = preg_replace( '~<title>[^<]*</title>~', '<title>' . $title . '</title>', $html, 1 );
	$html  = preg_replace( '~(<meta (?:property="og|name="twitter):title" content=")[^"]*~', '${1}' . $title, $html );
	if ( ! empty( $all[ $context['category'] ]['description'] ) && false === strpos( $html, '<meta name="description"' ) ) {
		$text = htmlspecialchars( $all[ $context['category'] ]['description'], ENT_QUOTES );
		$html = mespl_seo_add_to_head( $html, '<meta name="description" content="' . $text . '" /><meta property="og:description" content="' . $text . '" /><meta name="twitter:description" content="' . $text . '" />' );
	}
	return $html;
}

/** Replaces a page's search title in the title tag, share tags and schema. */
function mespl_seo_page_title( $html, $context ) {
	$all = function_exists( 'mespl_seo_titles' ) ? mespl_seo_titles() : array();
	if ( empty( $all[ $context['slug'] ] ) ) {
		return $html;
	}
	$title = $all[ $context['slug'] ];
	return str_replace( htmlspecialchars( $title['old'], ENT_QUOTES ), htmlspecialchars( $title['new'], ENT_QUOTES ), $html );
}

/** Default picture for links shared on WhatsApp, Facebook etc., only when the page has none. */
function mespl_seo_share_image( $html, $context ) {
	if ( false !== strpos( $html, 'property="og:image"' ) ) {
		return $html;
	}
	$img = $context['share_img'];
	return mespl_seo_add_to_head(
		$html,
		'<meta property="og:image" content="' . $img . '" /><meta property="og:image:width" content="1200" /><meta property="og:image:height" content="630" />'
		. '<meta property="og:image:type" content="image/jpeg" /><meta property="og:image:alt" content="MESPL - Murawat Engineering Services" /><meta name="twitter:image" content="' . $img . '" />'
	);
}

/** Answer-first introductions and question headings on the older articles. */
function mespl_seo_answers( $html, $context ) {
	$all = mespl_seo_articles();
	if ( empty( $all[ $context['slug'] ] ) ) {
		return $html;
	}
	$article  = $all[ $context['slug'] ];
	$headings = $article['headings'];
	$html     = preg_replace_callback(
		'~(<h2\b[^>]*>)([^<]*)(</h2>)~',
		function ( $m ) use ( $headings ) {
			$key = str_replace( "\u{2019}", "'", trim( html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' ) ) );
			return isset( $headings[ $key ] ) ? $m[1] . htmlspecialchars( $headings[ $key ], ENT_NOQUOTES ) . $m[3] : $m[0];
		},
		$html
	);
	if ( ! empty( $article['intro'] ) ) {
		$intro = $article['intro'];
		$html  = preg_replace_callback(
			'~(</h1>\s*<p class="wp-block-paragraph">)([^<]*)(</p>)~',
			function ( $m ) use ( $intro ) {
				// Only replace the introduction this was written for, so later edits in WordPress win.
				return 0 === strpos( $m[2], $intro['starts'] ) ? $m[1] . $intro['text'] . $m[3] : $m[0];
			},
			$html,
			1
		);
	}
	return $html;
}

/** Extra links in the "Related pages" list, for guides that few pages link to. */
function mespl_seo_related_links( $html, $context ) {
	$all = mespl_seo_related();
	if ( empty( $all[ $context['slug'] ] ) ) {
		return $html;
	}
	$items = '';
	foreach ( $all[ $context['slug'] ] as $path => $text ) {
		if ( ! preg_match( '~<a\b[^>]*href="[^"]*' . preg_quote( $path, '~' ) . '"~', $html ) ) {
			$items .= '<li><a href="' . $path . '">' . $text . '</a></li>';
		}
	}
	return preg_replace( '~(Related pages</h2>\s*<ul\b[^>]*>)~', '${1}' . $items, $html, 1 );
}

/** Hides one testimonial that praises a website design, not MESPL's engineering work. */
function mespl_seo_hide_testimonial( $html ) {
	$quote = strpos( $html, 'thrilled with the website designed by the team' );
	if ( false === $quote ) {
		return $html;
	}
	$box   = '<div class="testi-box-wrap">';
	$start = strrpos( substr( $html, 0, $quote ), $box );
	$next  = strpos( $html, $box, $quote );
	// Cut only when another review follows, so the end of this one is certain.
	return false === $start || false === $next ? $html : substr( $html, 0, $start ) . substr( $html, $next );
}

/** Local section on the city pages, placed before "Areas we cover". */
function mespl_seo_city_section( $html, $context ) {
	$all = mespl_seo_cities();
	if ( empty( $all[ $context['slug'] ] ) || false !== strpos( $html, 'mespl-city-guide' ) ) {
		return $html;
	}
	$areas = preg_match( '~>(?:Areas we cover in |Which Areas Of )~', $html, $found, PREG_OFFSET_CAPTURE ) ? $found[0][1] : false;
	$start = false === $areas ? false : strrpos( substr( $html, 0, $areas ), '<section class="elementor-section elementor-top-section' );
	if ( false === $start ) {
		return $html;
	}
	$city  = $all[ $context['slug'] ];
	$items = '';
	foreach ( $city['items'] as $question => $answer ) {
		$items .= '<div><h3>' . $question . '</h3><p>' . $answer . '</p></div>';
	}
	$section = '<style>.mespl-city-guide{max-width:1140px;margin:0 auto;padding:50px 15px}.mespl-city-guide h2{margin:0 0 28px}.mespl-city-guide h3{font-size:20px;line-height:1.35;margin:0 0 10px}'
		. '.mespl-city-guide p{margin:0}.mespl-city-guide a{color:#c2410c;text-decoration:underline}.mespl-city-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:30px 40px}</style>'
		. '<section class="mespl-city-guide"><h2>' . $city['heading'] . '</h2><div class="mespl-city-grid">' . $items . '</div></section>';
	$html = substr( $html, 0, $start ) . $section . substr( $html, $start );

	// HAZECO has run the Hazara region since July 2025. Also corrects the same answer in the FAQ schema.
	return str_replace( 'It depends on your area: PESCO or HAZECO in the Hazara region.', 'HAZECO, which took over the Hazara region from PESCO in July 2025.', $html );
}

/** Replaces outdated net metering wording in the page text and in the matching schema. */
function mespl_seo_net_billing_text( $html ) {
	if ( false === stripos( $html, 'net metering' ) && false === strpos( $html, 'AEDB' ) ) {
		return $html;
	}
	$map = array();
	foreach ( mespl_seo_net_billing() as $old => $new ) {
		$map[ $old ] = $new;
		// The same text as WordPress and JSON schema write it: curly quotes as entities or unicode escapes.
		$curly = str_replace( "'", "\u{2019}", $old );
		foreach ( array( $old, $curly ) as $text ) {
			$map[ $text ] = $new;
			$map[ str_replace( "\u{2019}", '&#8217;', $text ) ]    = $new;
			$map[ trim( json_encode( $text, JSON_UNESCAPED_SLASHES ), '"' ) ] = trim( json_encode( $new, JSON_UNESCAPED_SLASHES ), '"' );
		}
	}
	// strtr takes the longest match first and never rewrites its own output.
	$html = strtr( $html, $map );
	$html = preg_replace( '~(<t[dh]\b[^>]*>\s*(?:<strong>)?)Net metering((?:</strong>)?\s*</t[dh]>)~', '$1Grid export (net billing)$2', $html );
	return preg_replace( '~>Net metering with ([^<]+)</h2>~', '>Net billing (formerly net metering) with $1</h2>', $html );
}

/** Adds new content to single pages, and clearer link text to the waterproofing page from its related guides. */
function mespl_seo_page_content( $html, $context ) {
	if ( in_array( $context['slug'], array( 'roof-waterproofing-methods-cost', 'basement-waterproofing-leaks-fixes' ), true ) ) {
		return preg_replace( '~(<a\b[^>]*href="[^"]*/waterproofing-services/"[^>]*>)Waterproofing services</a>~', '$1Roof waterproofing services</a>', $html );
	}
	$all = mespl_seo_pages();
	if ( empty( $all[ $context['slug'] ] ) || false !== strpos( $html, 'mespl-extra' ) ) {
		return $html;
	}
	$page = $all[ $context['slug'] ];
	$html = str_replace( array_keys( $page['text'] ), array_values( $page['text'] ), $html );
	$css  = '<style>.mespl-extra{max-width:1140px;margin:0 auto;padding:50px 15px}.mespl-extra h2{margin:0 0 18px}.mespl-extra h3{font-size:20px;line-height:1.35;margin:0 0 10px}.mespl-extra p{margin:0}'
		. '.mespl-extra a{color:#c2410c;text-decoration:underline}.mespl-extra-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:30px 40px;margin-top:28px}'
		. '.mespl-extra-table{overflow-x:auto;margin-top:24px}.mespl-extra table{width:100%;min-width:560px;border-collapse:collapse;background:#fff;box-shadow:0 6px 24px rgba(0,0,0,.06)}'
		. '.mespl-extra th{background:#256670;color:#fff;padding:12px 14px;text-align:left;font-weight:600}.mespl-extra td{padding:12px 14px;border-bottom:1px solid #e5e5e5}'
		. '.mespl-extra-post{max-width:none;padding:10px 0 30px}.mespl-extra-post h2{font-weight:600}.mespl-extra-post th{font-family:"Open Sans",sans-serif}</style>';
	foreach ( $page['sections'] as $before => $section ) {
		$at    = strpos( $html, '>' . $before . '</h2>' );
		$start = false === $at ? false : strrpos( substr( $html, 0, $at ), '<section class="elementor-section elementor-top-section' );
		$class = 'mespl-extra';
		if ( false !== $at && false === $start ) {
			// Blog posts have no Elementor sections: go right before the heading, inside the article.
			$start = strrpos( substr( $html, 0, $at ), '<h2' );
			$class = 'mespl-extra mespl-extra-post';
		}
		if ( false === $start ) {
			continue;
		}
		$body = '';
		if ( ! empty( $section['table'] ) ) {
			foreach ( $section['table'] as $i => $row ) {
				$cell  = 0 === $i ? 'th' : 'td';
				$body .= '<tr><' . $cell . '>' . implode( '</' . $cell . '><' . $cell . '>', $row ) . '</' . $cell . '></tr>';
			}
			$body = '<div class="mespl-extra-table"><table>' . $body . '</table></div>';
		}
		if ( ! empty( $section['faqs'] ) ) {
			$schema = '';
			foreach ( $section['faqs'] as $question => $answer ) {
				$body   .= '<div><h3>' . $question . '</h3><p>' . $answer . '</p></div>';
				$schema .= json_encode( array(
					'@type'          => 'Question',
					'name'           => $question,
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => strip_tags( $answer ) ),
				) ) . ',';
			}
			$body = '<div class="mespl-extra-grid">' . $body . '</div>';
		}
		$html = substr( $html, 0, $start ) . $css . '<section class="' . $class . '"><h2>' . $section['heading'] . '</h2><p>' . $section['intro'] . '</p>' . $body . '</section>' . substr( $html, $start );
		$css  = '';
		if ( ! empty( $section['faqs'] ) ) {
			$html = preg_replace_callback(
				'~"@type":\s*"FAQPage",\s*"mainEntity":\s*\[~',
				function ( $m ) use ( $schema ) {
					return $m[0] . $schema;
				},
				$html,
				1
			);
		}
	}
	return $html;
}

function mespl_seo_add_to_head( $html, $tags ) {
	$pos = stripos( $html, '</head>' );
	return substr( $html, 0, $pos ) . $tags . "\n" . substr( $html, $pos );
}

/**
 * The buttons and the footer use +92 339 5151055 for WhatsApp, but some texts gave the call number for it.
 */
function mespl_seo_whatsapp_number( $html, $context ) {
	$call = '+92 320 5726330';
	$chat = '+92 339 5151055';
	$old  = '\+92 320 5726330';
	$html = preg_replace(
		array(
			'~\b(call) or WhatsApp( MESPL)?( on| at)? ' . $old . ' or (\+92 313 5939170), or email~i',
			'~\b(call) or WhatsApp( MESPL)?( on| at)? ' . $old . '(?=,? (?:or )?email)~i',
			'~\b(call) or WhatsApp( MESPL)?( on| at)? ' . $old . '~i',
			'~\b((?:on|by) WhatsApp (?:on|at)) ' . $old . '~',
			'~\bThe phone and WhatsApp number is ' . $old . '~',
			'~(>Phone and WhatsApp</td><td[^>]*>)' . $old . '~',
		),
		array(
			'$1$2$3 ' . $call . ' or $4, WhatsApp ' . $chat . ', or email',
			'$1$2$3 ' . $call . ', WhatsApp ' . $chat,
			'$1$2$3 ' . $call . ' or WhatsApp ' . $chat,
			'$1 ' . $chat,
			'The phone number is ' . $call . ' and the WhatsApp number is ' . $chat,
			'$1Call ' . $call . ', WhatsApp ' . $chat,
		),
		$html
	);
	return $html;
}

/**
 * The theme uses the Poppins font but never loads it. Elementor loads it on its own pages only.
 */
function mespl_seo_blog_font( $html, $context ) {
	if ( false !== strpos( $html, 'class="elementor elementor-' ) || false !== stripos( $html, 'Poppins:' ) ) {
		return $html;
	}
	// A link of its own: LiteSpeed serves a cached copy of the theme's font link, so changing that one has no effect.
	$link = '<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&#038;display=swap">';
	return preg_replace( '~</head>~i', $link . '</head>', $html, 1 );
}
