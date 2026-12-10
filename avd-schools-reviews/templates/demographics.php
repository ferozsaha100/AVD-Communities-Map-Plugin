<?php if ( ! defined( 'ABSPATH' ) ) exit;

$title_display = $atts['title'] ?: 'Demographics and Employment Data for ' . $data['location'];
$max_age = max( array_values( $data['age_groups'] ) ) ?: 1;
$edu_max = $data['education'] ? max( array_column( $data['education'], 'pct' ) ) : 100;
?>
<div class="avdsr-dem-wrap">

  <h2 class="avdsr-dem-title"><?php echo esc_html( strtoupper( $title_display ) ); ?></h2>

  <!-- Tabs -->
  <div class="avdsr-dem-tabs" role="tablist">
    <button class="avdsr-dem-tab avdsr-dem-tab--active" data-tab="population" type="button" role="tab">Population</button>
    <button class="avdsr-dem-tab" data-tab="households" type="button" role="tab">Households</button>
    <button class="avdsr-dem-tab" data-tab="employment" type="button" role="tab">Employment</button>
  </div>

  <!-- ════ POPULATION TAB ════ -->
  <div class="avdsr-dem-panel avdsr-dem-panel--active" data-panel="population">

    <p class="avdsr-dem-intro">
      <?php echo number_format( $data['total_pop'] ); ?> people call <?php echo esc_html( $data['location'] ); ?> home.
      The median age is <?php echo esc_html( $data['median_age'] ); ?> years.
      Data provided by the U.S. Census Bureau.
    </p>

    <div class="avdsr-dem-divider"></div>

    <!-- Key stats -->
    <div class="avdsr-dem-stats">
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo number_format( $data['total_pop'] ); ?></div>
        <div class="avdsr-dem-stat-label">TOTAL POPULATION</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo esc_html( $data['density_label'] ); ?></div>
        <div class="avdsr-dem-stat-label">POPULATION DENSITY</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo esc_html( $data['median_age'] ); ?></div>
        <div class="avdsr-dem-stat-label">MEDIAN AGE</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo esc_html( $data['male_pct'] ); ?> / <?php echo esc_html( $data['female_pct'] ); ?>%</div>
        <div class="avdsr-dem-stat-label">MEN VS WOMEN</div>
      </div>
    </div>

    <div class="avdsr-dem-divider"></div>

    <div class="avdsr-dem-charts">

      <!-- Age groups -->
      <div class="avdsr-dem-chart-block">
        <div class="avdsr-dem-chart-title">POPULATION BY AGE GROUP</div>
        <?php foreach ( $data['age_groups'] as $label => $val ) :
          $pct = $max_age > 0 ? round( ( $val / $max_age ) * 100 ) : 0;
        ?>
        <div class="avdsr-dem-bar-row">
          <div class="avdsr-dem-bar-track">
            <div class="avdsr-dem-bar-fill" style="width:<?php echo esc_attr( $pct ); ?>%" data-pct="<?php echo esc_attr( $pct ); ?>"></div>
          </div>
          <div class="avdsr-dem-bar-label"><?php echo esc_html( $label ); ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Education -->
      <?php if ( ! empty( $data['education'] ) ) : ?>
      <div class="avdsr-dem-chart-block">
        <div class="avdsr-dem-chart-title">EDUCATION LEVEL</div>

        <!-- Stacked bar -->
        <div class="avdsr-dem-edu-stack">
          <?php
          $colors = array('#7aada0','#a8c8c0','#c4dbd7','#b0c5c0','#d8e8e4');
          foreach ( $data['education'] as $i => $edu ) :
            $c = $colors[ $i % count( $colors ) ];
          ?>
          <div class="avdsr-dem-edu-seg" style="width:<?php echo esc_attr( $edu['pct'] ); ?>%;background:<?php echo esc_attr( $c ); ?>;" title="<?php echo esc_attr( $edu['label'] ); ?>: <?php echo esc_attr( $edu['pct'] ); ?>%"></div>
          <?php endforeach; ?>
        </div>

        <!-- Legend -->
        <?php foreach ( $data['education'] as $i => $edu ) :
          $c = $colors[ $i % count( $colors ) ];
        ?>
        <div class="avdsr-dem-edu-row">
          <span class="avdsr-dem-edu-dot" style="background:<?php echo esc_attr( $c ); ?>"></span>
          <span class="avdsr-dem-edu-name"><?php echo esc_html( $edu['label'] ); ?></span>
          <span class="avdsr-dem-edu-val"><?php echo number_format( $edu['count'] ); ?> (<?php echo esc_html( $edu['pct'] ); ?>%)</span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </div><!-- /.charts -->

  </div><!-- /population -->

  <!-- ════ HOUSEHOLDS TAB ════ -->
  <div class="avdsr-dem-panel" data-panel="households">
    <p class="avdsr-dem-intro">
      Household and housing data for <?php echo esc_html( $data['location'] ); ?>.
      Data provided by the U.S. Census Bureau.
    </p>
    <div class="avdsr-dem-divider"></div>
    <div class="avdsr-dem-stats">
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['median_income'] > 0 ? '$' . number_format( $data['median_income'] ) : '—'; ?></div>
        <div class="avdsr-dem-stat-label">MEDIAN HOUSEHOLD INCOME</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['median_home_val'] > 0 ? '$' . number_format( $data['median_home_val'] ) : '—'; ?></div>
        <div class="avdsr-dem-stat-label">MEDIAN HOME VALUE</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['total_units'] > 0 ? number_format( $data['total_units'] ) : '—'; ?></div>
        <div class="avdsr-dem-stat-label">TOTAL HOUSING UNITS</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <?php
        $occ_pct = ( $data['total_units'] > 0 && $data['occupied_units'] > 0 )
            ? round( $data['occupied_units'] / $data['total_units'] * 100 ) : 0;
        ?>
        <div class="avdsr-dem-stat-val"><?php echo $occ_pct > 0 ? esc_html( $occ_pct ) . '%' : '—'; ?></div>
        <div class="avdsr-dem-stat-label">OCCUPANCY RATE</div>
      </div>
    </div>
  </div><!-- /households -->

  <!-- ════ EMPLOYMENT TAB ════ -->
  <div class="avdsr-dem-panel" data-panel="employment">
    <p class="avdsr-dem-intro">
      Employment and labor force data for <?php echo esc_html( $data['location'] ); ?>.
      Data provided by the U.S. Census Bureau.
    </p>
    <div class="avdsr-dem-divider"></div>
    <div class="avdsr-dem-stats">
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['labor_force'] > 0 ? number_format( $data['labor_force'] ) : '—'; ?></div>
        <div class="avdsr-dem-stat-label">CIVILIAN LABOR FORCE</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['employment_rate'] > 0 ? esc_html( $data['employment_rate'] ) . '%' : '—'; ?></div>
        <div class="avdsr-dem-stat-label">EMPLOYMENT RATE</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val"><?php echo $data['unemployment_rate'] > 0 ? esc_html( $data['unemployment_rate'] ) . '%' : '—'; ?></div>
        <div class="avdsr-dem-stat-label">UNEMPLOYMENT RATE</div>
      </div>
      <div class="avdsr-dem-stat-sep"></div>
      <div class="avdsr-dem-stat">
        <div class="avdsr-dem-stat-val">
          <?php echo ( $data['employment_rate'] > 0 && $data['unemployment_rate'] > 0 )
              ? round( 100 - $data['employment_rate'] - $data['unemployment_rate'], 1 ) . '%'
              : '—'; ?>
        </div>
        <div class="avdsr-dem-stat-label">NOT IN LABOR FORCE</div>
      </div>
    </div>
  </div><!-- /employment -->

  <p class="avdsr-dem-source">Source: U.S. Census Bureau, American Community Survey 5-Year Estimates.</p>

</div><!-- /.avdsr-dem-wrap -->
