<?php
/**
 * Opening hours: weekly schedule, exceptions (holidays, private events) and "open now".
 *
 * All calculations use the site timezone (Europe/Stockholm if the site is set to UTC).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Weekdays, Monday first (ISO-8601 order).
 *
 * @return array<string,string> Key => Swedish name.
 */
function perla_weekdays() {
	return array(
		'mon' => __( 'Måndag', 'perla' ),
		'tue' => __( 'Tisdag', 'perla' ),
		'wed' => __( 'Onsdag', 'perla' ),
		'thu' => __( 'Torsdag', 'perla' ),
		'fri' => __( 'Fredag', 'perla' ),
		'sat' => __( 'Lördag', 'perla' ),
		'sun' => __( 'Söndag', 'perla' ),
	);
}

/**
 * Parses "15:00-19:00, 20:00-22:00" into [[ '15:00', '19:00' ], …].
 *
 * @param string $value Value.
 * @return array<int,array{0:string,1:string}>
 */
function perla_parse_ranges( $value ) {
	$ranges = array();
	foreach ( explode( ',', perla_sanitize_hours( $value ) ) as $range ) {
		if ( preg_match( '/^(\d{2}:\d{2})-(\d{2}:\d{2})$/', trim( $range ), $m ) ) {
			$ranges[] = array( $m[1], $m[2] );
		}
	}
	return $ranges;
}

/**
 * Exceptions keyed by date (Y-m-d).
 *
 * @return array<string,array{ranges:array,label:string,closed:bool}>
 */
function perla_hours_exceptions() {
	$out = array();
	foreach ( perla_lines( (string) perla_mod( 'hours_exceptions' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$date  = DateTimeImmutable::createFromFormat( '!Y-m-d', $parts[0] ?? '', perla_timezone() );
		if ( ! $date ) {
			continue;
		}
		$hours                           = $parts[1] ?? '';
		$ranges                          = preg_match( '/stängt|closed|stängd/i', $hours ) ? array() : perla_parse_ranges( $hours );
		$out[ $date->format( 'Y-m-d' ) ] = array(
			'ranges' => $ranges,
			'label'  => sanitize_text_field( $parts[2] ?? '' ),
			'closed' => array() === $ranges,
		);
	}
	ksort( $out );
	return $out;
}

/**
 * Opening ranges for a date, taking exceptions into account.
 *
 * @param DateTimeInterface $date Date.
 * @return array{ranges:array,label:string,exception:bool}
 */
function perla_hours_for_date( DateTimeInterface $date ) {
	$exceptions = perla_hours_exceptions();
	$key        = $date->format( 'Y-m-d' );
	if ( isset( $exceptions[ $key ] ) ) {
		return array(
			'ranges'    => $exceptions[ $key ]['ranges'],
			'label'     => $exceptions[ $key ]['label'],
			'exception' => true,
		);
	}
	$day = strtolower( $date->format( 'D' ) );
	return array(
		'ranges'    => perla_parse_ranges( (string) perla_mod( 'hours_' . $day ) ),
		'label'     => '',
		'exception' => false,
	);
}

/**
 * Current status, e.g. open until 19:00 or opening on Wednesday 15:00.
 *
 * @param DateTimeImmutable|null $now Time to evaluate (for tests), defaults to now.
 * @return array{open:bool,text:string,closes:string,next:string}
 */
function perla_open_status( $now = null ) {
	$tz  = perla_timezone();
	$now = $now ? $now->setTimezone( $tz ) : new DateTimeImmutable( 'now', $tz );
	$hm  = $now->format( 'H:i' );

	$today = perla_hours_for_date( $now );
	foreach ( $today['ranges'] as list( $from, $to ) ) {
		if ( $hm >= $from && $hm < $to ) {
			return array(
				'open'   => true,
				/* translators: %s: closing time */
				'text'   => sprintf( __( 'Öppet nu – stänger kl. %s', 'perla' ), perla_format_time( $to ) ),
				'closes' => $to,
				'next'   => '',
			);
		}
	}

	// Next opening within two weeks.
	for ( $i = 0; $i < 14; $i++ ) {
		$day   = $now->modify( '+' . $i . ' days' );
		$hours = 0 === $i ? $today : perla_hours_for_date( $day );
		foreach ( $hours['ranges'] as list( $from ) ) {
			if ( 0 === $i && $hm >= $from ) {
				continue;
			}
			$closed = $today['ranges'] ? __( 'Stängt för idag', 'perla' ) : __( 'Stängt idag', 'perla' );
			if ( 0 === $i ) {
				/* translators: %s: opening time */
				$text = sprintf( __( 'Stängt just nu – öppnar kl. %s idag', 'perla' ), perla_format_time( $from ) );
			} elseif ( 1 === $i ) {
				/* translators: 1: "Stängt idag" or "Stängt för idag", 2: opening time */
				$text = sprintf( __( '%1$s – öppnar i morgon kl. %2$s', 'perla' ), $closed, perla_format_time( $from ) );
			} else {
				$days = perla_weekdays();
				$name = mb_strtolower( $days[ strtolower( $day->format( 'D' ) ) ] );
				/* translators: 1: "Stängt idag" or "Stängt för idag", 2: weekday, 3: opening time */
				$text = sprintf( __( '%1$s – öppnar på %2$s kl. %3$s', 'perla' ), $closed, $name, perla_format_time( $from ) );
			}
			return array(
				'open'   => false,
				'text'   => $text,
				'closes' => '',
				'next'   => $day->format( 'Y-m-d' ) . ' ' . $from,
			);
		}
	}

	return array(
		'open'   => false,
		'text'   => __( 'Stängt', 'perla' ),
		'closes' => '',
		'next'   => '',
	);
}

/**
 * "15:00" => "15.00" (Swedish style).
 *
 * @param string $time Time.
 * @return string
 */
function perla_format_time( $time ) {
	return str_replace( ':', '.', $time );
}

/**
 * Human readable ranges: "15.00–19.00".
 *
 * @param array $ranges Ranges.
 * @return string
 */
function perla_format_ranges( $ranges ) {
	if ( ! $ranges ) {
		return __( 'Stängt', 'perla' );
	}
	return implode(
		', ',
		array_map(
			static function ( $r ) {
				return perla_format_time( $r[0] ) . '–' . perla_format_time( $r[1] );
			},
			$ranges
		)
	);
}

/**
 * Weekly schedule rows, with closed days merged as "Måndag–tisdag: Stängt" when consecutive.
 *
 * @param bool $merge Merge consecutive days with identical hours.
 * @return array<int,array{days:string,hours:string,today:bool,closed:bool}>
 */
function perla_weekly_rows( $merge = false ) {
	$days  = perla_weekdays();
	$today = strtolower( ( new DateTimeImmutable( 'now', perla_timezone() ) )->format( 'D' ) );
	$rows  = array();
	foreach ( $days as $key => $label ) {
		$ranges = perla_parse_ranges( (string) perla_mod( 'hours_' . $key ) );
		$hours  = perla_format_ranges( $ranges );
		$last   = count( $rows ) - 1;
		if ( $merge && $last >= 0 && $rows[ $last ]['hours'] === $hours ) {
			$rows[ $last ]['to']    = $label;
			$rows[ $last ]['today'] = $rows[ $last ]['today'] || $key === $today;
			continue;
		}
		$rows[] = array(
			'from'   => $label,
			'to'     => '',
			'hours'  => $hours,
			'today'  => $key === $today,
			'closed' => ! $ranges,
		);
	}
	foreach ( $rows as &$row ) {
		$row['days'] = $row['to'] ? $row['from'] . '–' . mb_strtolower( $row['to'] ) : $row['from'];
	}
	unset( $row );
	return $rows;
}

/**
 * Exceptions within the next N days (for display and the dashboard).
 *
 * @param int $days Days ahead.
 * @return array<string,array>
 */
function perla_upcoming_exceptions( $days = 14 ) {
	$tz    = perla_timezone();
	$from  = ( new DateTimeImmutable( 'today', $tz ) )->format( 'Y-m-d' );
	$until = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+' . (int) $days . ' days' )->format( 'Y-m-d' );
	return array_filter(
		perla_hours_exceptions(),
		static function ( $date ) use ( $from, $until ) {
			return $date >= $from && $date <= $until;
		},
		ARRAY_FILTER_USE_KEY
	);
}

/**
 * Schema.org openingHoursSpecification.
 *
 * @return array
 */
function perla_opening_hours_schema() {
	$map  = array(
		'mon' => 'Monday',
		'tue' => 'Tuesday',
		'wed' => 'Wednesday',
		'thu' => 'Thursday',
		'fri' => 'Friday',
		'sat' => 'Saturday',
		'sun' => 'Sunday',
	);
	$spec = array();
	foreach ( $map as $key => $day ) {
		foreach ( perla_parse_ranges( (string) perla_mod( 'hours_' . $key ) ) as list( $from, $to ) ) {
			$spec[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'https://schema.org/' . $day,
				'opens'     => $from,
				'closes'    => $to,
			);
		}
	}
	foreach ( perla_upcoming_exceptions( 60 ) as $date => $exception ) {
		$ranges = $exception['ranges'] ? $exception['ranges'] : array( array( '00:00', '00:00' ) );
		foreach ( $ranges as list( $from, $to ) ) {
			$spec[] = array(
				'@type'        => 'OpeningHoursSpecification',
				'validFrom'    => $date,
				'validThrough' => $date,
				'opens'        => $from,
				'closes'       => $to,
			);
		}
	}
	return $spec;
}
