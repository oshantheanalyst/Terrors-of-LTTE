<?php
$contentFile = __DIR__ . '/content.json';
$content = file_exists($contentFile) ? json_decode(file_get_contents($contentFile), true) : [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terrors of LTTE - Documenting the Sri Lankan Civil War (1983–2009)</title>
  <meta name="description"
    content="A comprehensive historical documentation of the LTTE and the 26-year Sri Lankan civil war, its impact on civilians, and the path to reconciliation.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

  <!-- Navigation -->
  <nav class="navbar" role="navigation" aria-label="Main navigation">
    <div class="nav-container">
      <a href="#home" class="nav-logo">Terrors&nbsp;of&nbsp;<span>LTTE</span></a>
      <ul class="nav-links" id="navLinks">
        <li><a href="#home">Home</a></li>
        <li><a href="#tamil-eelam">Tamil&nbsp;Eelam</a></li>
        <li><a href="#timeline">Timeline</a></li>
        <li><a href="#attacks">Attacks</a></li>
        <li><a href="#child-soldiers">Child&nbsp;Soldiers</a></li>
        <li><a href="#suicide-bombings">Suicide&nbsp;Bombings</a></li>
        <li><a href="#impact">Impact</a></li>
        <li><a href="#sla-response">Sri&nbsp;Lankan&nbsp;Forces</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#reconciliation">Reconciliation</a></li>
        <li><a href="#resources">Resources</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero" id="home">
    <div class="hero-content">
      <div class="hero-badge">Historical Documentation</div>
      <h1><?= !empty($content['hero_title']) ? $content['hero_title'] : 'The Sri Lankan <em>Civil War</em>' ?></h1>
      <p class="hero-subtitle">
        <?= htmlspecialchars($content['hero_subtitle'] ?? 'A factual chronicle of the 26-year armed conflict between the Sri Lankan government and the Liberation Tigers of Tamil Eelam (LTTE), documenting the human cost across all communities.') ?>
      </p>
      <div class="hero-stats">
        <div class="hero-stat"><span class="number" data-count="26" data-suffix=" Years">0</span><span
            class="label">Duration</span></div>
        <div class="hero-stat"><span class="number" data-count="100000" data-suffix="+">0</span><span
            class="label">Lives Lost</span></div>
        <div class="hero-stat"><span class="number" data-count="800000" data-suffix="+">0</span><span
            class="label">Displaced</span></div>
      </div>
      <p class="hero-meta">Sources: United Nations, ICRC, Human Rights Watch &bull; Period: July 1983 – May 2009</p>
    </div>
  </section>

  <!-- Tamil Eelam: The Separatist Myth -->
  <section class="section" id="tamil-eelam">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Historical Analysis</span>
        <h2>The Myth of "Tamil Eelam"</h2>
        <p>How the LTTE used the concept of a separate homeland as justification to divide a sovereign nation.</p>
        <div class="section-divider"></div>
      </div>

      <div class="content-block fade-in">
        <h3>A Separatist Agenda, Not a Liberation Movement</h3>
        <p>The concept of "Tamil Eelam" - a proposed independent Tamil state comprising the Northern and Eastern
          Provinces of Sri Lanka - was the central ideology of the LTTE. However, multiple international bodies,
          governments, and scholars have concluded that this was fundamentally a <strong>secessionist agenda aimed at
            dividing a sovereign, unitary nation</strong>, rather than a legitimate liberation cause.</p>
        <p>Sri Lanka has been a unified nation since independence in 1948. The Northern and Eastern Provinces constitute
          approximately <strong>one-third of Sri Lanka's total land area and two-thirds of its coastline</strong>,
          despite Tamils comprising roughly 15% of the population. The LTTE's claim over these territories would have
          partitioned the island, displacing Sinhalese and Muslim communities who had lived there for centuries.</p>
        <div class="quote-block">
          <blockquote>"The LTTE does not represent the Tamil people. It is a terrorist organization that has hijacked
            the legitimate grievances of Tamils to pursue a violent secessionist agenda."</blockquote>
          <cite>- UN Secretary-General Ban Ki-moon, Statement on Sri Lanka, 2009</cite>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>International Recognition as a Terrorist Organization</h3>
        <p>The LTTE was designated a terrorist organization by <strong>32 countries</strong>, including the United
          States, the European Union, the United Kingdom, Canada, and India. None of these nations recognized "Tamil
          Eelam" as a legitimate state or the LTTE's secessionist claims as valid.</p>
        <div class="fact-box">
          <h4>Countries That Banned the LTTE</h4>
          <ul>
            <li><strong>United States</strong> - Designated as Foreign Terrorist Organization (FTO) in 1997 (U.S. State
              Department)</li>
            <li><strong>European Union</strong> - Banned in 2006 under EU Council Common Position 2001/931/CFSP</li>
            <li><strong>India</strong> - Banned under Unlawful Activities (Prevention) Act, 1967, following Rajiv
              Gandhi's assassination</li>
            <li><strong>United Kingdom</strong> - Proscribed under the Terrorism Act 2000</li>
            <li><strong>Canada</strong> - Listed under the Criminal Code as a terrorist entity in 2006</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Why "Tamil Eelam" Was Never Viable</h3>
        <p>Scholars and international analysts have identified several reasons why the separatist claim lacked
          legitimacy:</p>
        <div class="fact-box">
          <h4>Evidence Against Separatism</h4>
          <ul>
            <li><strong>Multi-ethnic territories:</strong> The claimed "homeland" was inhabited by significant Sinhalese
              and Muslim populations who were forcibly expelled by the LTTE (ICG Report, 2008)</li>
            <li><strong>No democratic mandate:</strong> The LTTE never held a free, democratic referendum among Tamils;
              they assassinated Tamil leaders who opposed separatism (HRW, 2006)</li>
            <li><strong>Majority of Tamils lived outside the "homeland":</strong> More Tamils lived in Colombo and other
              southern cities than in the Northern Province (Sri Lanka Census, 2001)</li>
            <li><strong>International law:</strong> The UN upheld Sri Lanka's territorial integrity; no UN resolution
              ever supported Tamil Eelam (UN Security Council records)</li>
            <li><strong>LTTE authoritarianism:</strong> The proposed "state" was a one-party military dictatorship under
              Prabhakaran, with no democratic institutions (Freedom House, 2008)</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Silencing Tamil Moderates</h3>
        <p>The LTTE systematically eliminated Tamil political leaders who sought peaceful, democratic solutions within a
          united Sri Lanka. This campaign of assassinations ensured that <strong>no alternative Tamil voice</strong>
          could challenge the separatist narrative:</p>
        <div class="fact-box">
          <h4>Tamil Leaders Assassinated by LTTE</h4>
          <ul>
            <li><strong>Alfred Duraiappah</strong> (July 1975) - Mayor of Jaffna; assassinated by Velupillai Prabhakaran
              and three others, marking the LTTE's first major political assassination.</li>
            <li><strong>V. Dharmalingam &amp; K. Alalasundaram</strong> (September 1985) - Former TULF Members of
              Parliament; abducted and killed by the LTTE.</li>
            <li><strong>Appapillai Amirthalingam</strong> (July 1989) - Leader of the Tamil United Liberation Front
              (TULF) and former Leader of the Opposition; shot at his Colombo home.</li>
            <li><strong>A. Thangathurai</strong> (July 1997) - TULF Member of Parliament; shot in Trincomalee.</li>
            <li><strong>Neelan Tiruchelvam</strong> (July 1999) - Constitutional scholar, academic, and TULF MP who
              drafted devolution frameworks to peacefully resolve the conflict; killed by a suicide bomber.</li>
            <li><strong>Lakshman Kadirgamar</strong> (August 2005) - Foreign Minister of Sri Lanka; an ethnic Tamil who
              campaigned globally to designate the LTTE as a terrorist group; shot by an LTTE sniper at his Colombo
              home.</li>
            <li><strong>Kethesh Loganathan</strong> (August 2006) - Human rights advocate, peace activist, and Deputy
              Secretary-General of the Peace Secretariat; shot outside his home.</li>
          </ul>
        </div>
        <div class="quote-block">
          <blockquote>"The LTTE killed more Tamil leaders than any other force in Sri Lanka's history. Their goal was
            not Tamil liberation - it was total control."</blockquote>
          <cite>- Rohan Gunaratna, "Inside Al Qaeda and Beyond," 2002; Professor of Security Studies, RSIS
            Singapore</cite>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Academic &amp; International References</h3>
        <div class="fact-box">
          <h4>Cited Sources</h4>
          <ul>
            <li>Rohan Gunaratna, <em>"Sri Lanka's Ethnic Crisis and National Security"</em> (South Asian Network on
              Conflict Research, 1998)</li>
            <li>International Crisis Group, <em>"Sri Lanka's Return to War"</em> (Report No. 146, 2008)</li>
            <li>Human Rights Watch, <em>"Funding the Final War: LTTE Intimidation and Extortion in the Tamil
                Diaspora"</em> (2006)</li>
            <li>U.S. Department of State, <em>"Country Reports on Terrorism"</em> (Annual reports 1997–2009)</li>
            <li>UN Panel of Experts, <em>"Report on Accountability in Sri Lanka"</em> (March 2011)</li>
            <li>Freedom House, <em>"Freedom in the World: Sri Lanka"</em> (Annual reports 2001–2009)</li>
          </ul>
        </div>
      </div>

    </div>
  </section>

  <!-- Timeline -->
  <section class="section" id="timeline">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Chronology</span>
        <h2>Timeline of Key Events</h2>
        <p>A chronological record of the major events that shaped the conflict.</p>
        <div class="section-divider"></div>
      </div>
      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">May 1976</div>
            <h3>Formation of the LTTE</h3>
            <p>Velupillai Prabhakaran forms the LTTE. Soon after, they openly ask for a separate Tamil country.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">July 1983</div>
            <h3>Black July</h3>
            <p>Anti-Tamil riots kill between 400 and 3,000 Tamils after the LTTE attacks Army soldiers. This event
              starts the civil war.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">1987</div>
            <h3>Indo-Sri Lanka Accord</h3>
            <p>India sends the Indian Peace Keeping Force (IPKF) to stop the fighting. The plan fails, and Indian forces
              end up fighting the LTTE.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">October 1990</div>
            <h3>Expulsion of Northern Muslims</h3>
            <p>The LTTE forces 75,000 Muslims to leave the Northern Province. They are given only two hours to leave
              their homes with just the clothes they are wearing.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">May 1991</div>
            <h3>Assassination of Rajiv Gandhi</h3>
            <p>Former Indian PM Rajiv Gandhi is killed by an LTTE suicide bomber at an election rally in India.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">May 1993</div>
            <h3>Assassination of President Premadasa</h3>
            <p>Sri Lankan President Ranasinghe Premadasa is killed by an LTTE suicide bomber at a rally in Colombo.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">January 1996</div>
            <h3>Central Bank Bombing</h3>
            <p>An LTTE truck bomb at the Central Bank in Colombo kills 91 people and hurts over 1,400. It is one of the
              worst attacks of the war.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">April 2000</div>
            <h3>Fall of Elephant Pass</h3>
            <p>The LTTE captures the strong Elephant Pass army base. It is a big defeat for the Sri Lankan Army before
              they start to rebuild their forces.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">2002–2006</div>
            <h3>Ceasefire Period</h3>
            <p>Norway helps sign a ceasefire agreement. However, the LTTE leaves the peace talks in 2003 and breaks the
              rules thousands of times. The LTTE's actions break the ceasefire and start the war again.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">December 2004</div>
            <h3>The Asian Tsunami</h3>
            <p>A huge tsunami hits Sri Lanka, killing over 30,000 people. The fighting stops for a short time while both
              sides help the victims.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">2006–2009</div>
            <h3>Eelam War IV</h3>
            <p>The Sri Lankan military starts its final attack. The LTTE is pushed into a small area in the northeast.
            </p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">January 2009</div>
            <h3>Capture of Kilinochchi</h3>
            <p>The Sri Lankan Army captures Kilinochchi, the main city used by the LTTE. This is a big defeat for the
              LTTE and shows they are losing the war.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-card">
            <div class="timeline-date">May 2009</div>
            <h3>End of the War</h3>
            <p>LTTE leader Velupillai Prabhakaran is killed. The government wins, ending the 26-year civil war. A UN
              report later says over 40,000 civilians died in the final months.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Attacks & Casualties -->
  <section class="section" id="attacks">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Documentation</span>
        <h2>Civilian Casualties &amp; Major Attacks</h2>
        <p>A comprehensive record of every major documented LTTE attack on civilians, infrastructure, and political
          figures - sourced from government records, UN reports, and international media archives.</p>
        <div class="section-divider"></div>
      </div>
      <div class="content-warning fade-in">
        <span class="warning-icon">⚠️</span>
        <p><strong>Content Warning:</strong> This section documents acts of terrorism and mass violence. All information
          is sourced from verified international records, government commissions, and peer-reviewed academic sources.
        </p>
      </div>

      <!-- Political Assassinations -->
      <div class="content-block fade-in">
        <h3>Political Assassinations</h3>
        <p>The LTTE conducted the most systematic campaign of political assassinations in South Asian history,
          eliminating heads of state, ministers, military commanders, and Tamil moderates who sought peaceful solutions.
        </p>
        <div class="fact-box">
          <h4>Heads of State &amp; Senior Officials</h4>
          <ul>
            <li><strong>Rajiv Gandhi</strong> (May 1991) - Former Prime Minister of India; killed by Black Tiger suicide
              bomber Thenmozhi Rajaratnam at Sriperumbudur election rally. 14 others killed.</li>
            <li><strong>Ranasinghe Premadasa</strong> (May 1993) - President of Sri Lanka; suicide bomber killed him at
              a May Day rally in Colombo. 23 others killed.</li>
            <li><strong>Gamini Dissanayake</strong> (October 1994) - Presidential candidate; killed along with 53 others
              at an election rally in Colombo.</li>
            <li><strong>Lakshman Kadirgamar</strong> (August 2005) - Foreign Minister of Sri Lanka; shot by LTTE sniper
              at his Colombo residence.</li>
            <li><strong>Ranjan Wijeratne</strong> (March 1991) - Deputy Defence Minister; killed by a car bomb in
              Colombo.</li>
            <li><strong>C.V. Gooneratne</strong> (June 2000) - Minister of Industrial Development; killed by a suicide
              bomber.</li>
            <li><strong>Clancy Fernando</strong> (November 1992) - Navy Commander; killed by suicide cyclist in Colombo.
            </li>
            <li><strong>Kobbekaduwa &amp; 7 generals</strong> (August 1992) - Killed when their vehicle hit an LTTE land
              mine in Kayts.</li>
          </ul>
        </div>
        <div class="fact-box">
          <h4>Tamil Moderate Leaders Assassinated by LTTE</h4>
          <ul>
            <li><strong>Alfred Duraiappah</strong> (July 1975) - Mayor of Jaffna; the LTTE's first major political
              assassination.</li>
            <li><strong>V. Dharmalingam &amp; K. Alalasundaram</strong> (September 1985) - Former TULF MPs; abducted and
              killed by the LTTE.</li>
            <li><strong>Appapillai Amirthalingam</strong> (July 1989) - Leader of TULF and former Leader of the
              Opposition; shot at his Colombo home.</li>
            <li><strong>A. Thangathurai</strong> (July 1997) - TULF MP; shot dead in Trincomalee.</li>
            <li><strong>Neelan Tiruchelvam</strong> (July 1999) - Constitutional scholar and MP; killed by a suicide
              bomber in Colombo.</li>
            <li><strong>Kethesh Loganathan</strong> (August 2006) - Peace activist and Deputy Secretary-General of the
              Peace Secretariat; shot outside his home.</li>
          </ul>
        </div>
      </div>

      <!-- Comprehensive Bombing Table -->
      <div class="content-block fade-in">
        <h3>Complete Record of Major Bombings &amp; Massacres</h3>
        <p>The following is the most comprehensive documented list of LTTE attacks on civilians and civilian
          infrastructure. Sources: Sri Lanka Government, UN Panel of Experts (2011), Human Rights Watch, and
          international news archives.</p>

        <!-- Filter Controls -->
        <div class="filter-bar">
          <button class="filter-btn active" data-filter="all">All Incidents</button>
          <button class="filter-btn" data-filter="bombing">Bombings</button>
          <button class="filter-btn" data-filter="massacre">Massacres</button>
          <button class="filter-btn" data-filter="religious">Religious Sites</button>
          <button class="filter-btn" data-filter="transport">Transport</button>
          <button class="filter-btn" data-filter="economic">Economic</button>
        </div>

        <div class="attack-table-wrap">
          <table class="attack-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Incident</th>
                <th>Location</th>
                <th>Killed</th>
                <th>Type</th>
              </tr>
            </thead>
            <tbody>
              <tr data-type="massacre">
                <td>Nov 1984</td>
                <td>Dollar &amp; Kent Farm Massacre</td>
                <td>Mullaitivu</td>
                <td>100+</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="massacre religious">
                <td>May 1985</td>
                <td>Sri Maha Bodhi Massacre - Gunmen opened fire on pilgrims at Buddhism's most sacred site</td>
                <td>Anuradhapura</td>
                <td>146</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Apr 1987</td>
                <td>Habarana Bus Ambush - LTTE stopped &amp; massacred civilians on multiple buses</td>
                <td>Habarana</td>
                <td>127</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="massacre religious">
                <td>Jun 1987</td>
                <td>Aranthalawa Massacre - 33 Buddhist novice monks hacked to death</td>
                <td>Ampara</td>
                <td>33</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jan 1988</td>
                <td>Trincomalee Bus Bombing</td>
                <td>Trincomalee</td>
                <td>21</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="massacre religious">
                <td>Aug 1990</td>
                <td>Kattankudy Mosque Massacre - Gunmen entered two mosques and opened fire on worshippers at prayer
                </td>
                <td>Batticaloa</td>
                <td>147</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="massacre religious">
                <td>Aug 1990</td>
                <td>Eravur Mosque Attack - Coordinated with Kattankudy attack</td>
                <td>Batticaloa</td>
                <td>70+</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="massacre">
                <td>Oct 1990</td>
                <td>Expulsion of 75,000 Muslims - Given 2 hours to leave Northern Province</td>
                <td>Northern Province</td>
                <td>-</td>
                <td><span class="tag tag-massacre">Ethnic Cleansing</span></td>
              </tr>
              <tr data-type="massacre">
                <td>Aug 1992</td>
                <td>Palliyagodella Massacre - Muslim villagers attacked at night</td>
                <td>Polonnaruwa</td>
                <td>167</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Nov 1992</td>
                <td>Clancy Fernando Assassination - Navy Commander killed by suicide cyclist</td>
                <td>Colombo</td>
                <td>1+</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing">
                <td>May 1993</td>
                <td>President Premadasa Assassination - Suicide bomb at May Day rally</td>
                <td>Colombo</td>
                <td>24</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Oct 1994</td>
                <td>Gamini Dissanayake Assassination - Presidential candidate killed at rally</td>
                <td>Colombo</td>
                <td>54</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="massacre">
                <td>Oct 1995</td>
                <td>Gonagala Village Massacre - Night attack on sleeping villagers</td>
                <td>Batticaloa</td>
                <td>42</td>
                <td><span class="tag tag-massacre">Massacre</span></td>
              </tr>
              <tr data-type="bombing economic">
                <td>Jan 1996</td>
                <td>Central Bank Bombing - Truck bomb in heart of Colombo's financial district; deadliest urban attack
                </td>
                <td>Colombo</td>
                <td>91</td>
                <td><span class="tag tag-bombing">Truck Bomb</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jul 1996</td>
                <td>Dehiwala Train Bombing - Bomb planted under seat of packed commuter train</td>
                <td>Dehiwala</td>
                <td>64</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jul 1996</td>
                <td>Colombo Pettah Bus Stand Bombing</td>
                <td>Colombo</td>
                <td>12</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing economic">
                <td>Oct 1997</td>
                <td>Colombo World Trade Centre Attack - Truck bomb targeting financial hub</td>
                <td>Colombo</td>
                <td>18</td>
                <td><span class="tag tag-bombing">Truck Bomb</span></td>
              </tr>
              <tr data-type="bombing religious">
                <td>Jan 1998</td>
                <td>Temple of the Tooth Attack - UNESCO World Heritage Site bombed on Sri Lanka's 50th Independence Day
                </td>
                <td>Kandy</td>
                <td>17</td>
                <td><span class="tag tag-bombing">Truck Bomb</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Feb 1998</td>
                <td>Habarana Bus Bombing - Suicide attack on civilian bus</td>
                <td>Habarana</td>
                <td>32</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Dec 1999</td>
                <td>President Kumaratunga Assassination Attempt - Suicide bomb at election rally, President lost sight
                  in one eye</td>
                <td>Colombo</td>
                <td>26+</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Apr 2000</td>
                <td>Colombo Bombing - Multiple civilian targets hit</td>
                <td>Colombo</td>
                <td>26</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing economic">
                <td>Jul 2001</td>
                <td>Bandaranaike International Airport Attack - 14 aircraft destroyed, SriLankan Airlines crippled,
                  $350M+ losses</td>
                <td>Katunayake</td>
                <td>7</td>
                <td><span class="tag tag-bombing">Commando Raid</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jul 2001</td>
                <td>Slave Island Bus Bombing</td>
                <td>Colombo</td>
                <td>16</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Aug 2005</td>
                <td>Lakshman Kadirgamar Assassination - Foreign Minister shot by sniper at home</td>
                <td>Colombo</td>
                <td>1</td>
                <td><span class="tag tag-bombing">Sniper</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Apr 2006</td>
                <td>Kebitigollawa Claymore Mine - Naval bus hit; mostly women and children killed</td>
                <td>Kebithigollewa</td>
                <td>64</td>
                <td><span class="tag tag-bombing">Claymore Mine</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jun 2006</td>
                <td>Anuradhapura Bus Bombing</td>
                <td>Anuradhapura</td>
                <td>8</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Oct 2006</td>
                <td>Digampathana Bus Bombing - Crowded civilian bus hit by suicide bomber</td>
                <td>Digampathana</td>
                <td>103</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Nov 2006</td>
                <td>Nadarajah Raviraj Assassination - Tamil MP shot in Colombo</td>
                <td>Colombo</td>
                <td>1</td>
                <td><span class="tag tag-bombing">Assassination</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Jan 2008</td>
                <td>Dambulla Bus Bombing</td>
                <td>Dambulla</td>
                <td>27</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Feb 2008</td>
                <td>Colombo Fort Railway Station Bombing - Peak-hour commuter crowds targeted</td>
                <td>Colombo</td>
                <td>12</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing transport">
                <td>Apr 2008</td>
                <td>Piliyandala Bus Bombing</td>
                <td>Colombo</td>
                <td>23</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
              <tr data-type="bombing transport religious">
                <td>Oct 2008</td>
                <td>Anuradhapura Bus Bombing - Women and children returning from religious pilgrimage</td>
                <td>Anuradhapura</td>
                <td>28</td>
                <td><span class="tag tag-bombing">Bombing</span></td>
              </tr>
              <tr data-type="bombing">
                <td>Nov 2008</td>
                <td>Colombo Suicide Bombing - Attack at military checkpoint</td>
                <td>Colombo</td>
                <td>6</td>
                <td><span class="tag tag-bombing">Suicide</span></td>
              </tr>
            </tbody>
          </table>
        </div>
        <p style="color:var(--gray-500);font-size:0.8rem;margin-top:12px">Sources: Sri Lanka Ministry of Defence, UN
          Panel of Experts Report (A/HRC/16/CRP.2), Human Rights Watch, Amnesty International, AP, BBC, Reuters</p>
      </div>

      <div class="content-block fade-in">
        <h3>Bombing Campaigns</h3>
        <p>The LTTE conducted over 200 attacks against civilian targets throughout the conflict, including bus bombings,
          marketplace attacks, and assaults on religious sites. The following is a comprehensive list of major
          documented
          incidents:</p>
        <div class="fact-box">
          <h4>Major Bombing Incidents</h4>
          <ul>
            <li><strong>Central Bank bombing</strong> (January 1996) - 91 killed, 1,400+ injured in Colombo's financial
              district</li>
            <li><strong>Temple of the Tooth attack</strong> (January 1998) - UNESCO World Heritage Site in Kandy bombed,
              17
              killed</li>
            <li><strong>Colombo World Trade Centre attack</strong> (October 1997) - Truck bomb kills 18, injures 110
            </li>
            <li><strong>Bandaranaike Airport attack</strong> (July 2001) - 14 aircraft destroyed, $350M+ in damages,
              crippled national airline</li>
            <li><strong>Dehiwala train bombing</strong> (July 1996) - 64 civilians killed on a packed commuter train
            </li>
            <li><strong>Maradana bus bombing</strong> (July 2001) - Suicide attack on a city bus kills 15 civilians</li>
            <li><strong>Colombo Fort Railway bombing</strong> (February 2008) - 12 killed, 100+ injured at Colombo's
              main
              railway station</li>
            <li><strong>Pettah bus stand bombing</strong> (January 1996) - 9 killed in crowded Colombo bus station</li>
            <li><strong>Kandy Dalada Maligawa approach</strong> (1998) - Vehicle bomb targeting pilgrims, 8 killed</li>
            <li><strong>Slave Island bombing</strong> (October 2007) - 6 killed, 30 wounded in commercial district</li>
            <li><strong>Nugegoda bus bombing</strong> (April 2006) - 10 killed in suburban Colombo attack</li>
            <li><strong>Kebithigollewa bus massacre</strong> (June 2006) - Claymore mine attack on a civilian bus kills
              64,
              mostly women and children</li>
            <li><strong>Digampathana bus bombing</strong> (October 2006) - 103 Navy personnel and civilians killed</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Village &amp; Civilian Massacres</h3>
        <p>The LTTE carried out numerous attacks on border villages, systematically targeting Sinhalese and Muslim
          civilians
          living near the conflict zone. These massacres were designed to ethnically cleanse areas claimed for "Tamil
          Eelam."</p>
        <div class="fact-box">
          <h4>Documented Massacres</h4>
          <ul>
            <li><strong>Aranthalawa massacre</strong> (June 1987) - 33 unarmed Buddhist monks hacked to death while
              travelling by bus</li>
            <li><strong>Kattankudy mosque massacre</strong> (August 1990) - 147 Muslim worshippers killed during evening
              prayers</li>
            <li><strong>Eravur mosque attack</strong> (August 1990) - Muslim civilians killed in coordinated attack
              alongside Kattankudy</li>
            <li><strong>Palliyagodella massacre</strong> (August 1992) - 200+ Muslim villagers killed in Polonnaruwa
              District</li>
            <li><strong>Anuradhapura massacre</strong> (May 1985) - 146 Sinhalese civilians gunned down at the sacred
              Sri
              Maha Bodhi</li>
            <li><strong>Dollar Farm &amp; Kent Farm massacre</strong> (November 1984) - 100+ Sinhalese farm workers
              killed
              in Mullaitivu</li>
            <li><strong>Kebithigollewa massacre</strong> (June 2006) - 68 civilians including schoolchildren killed by
              claymore mine</li>
            <li><strong>Habarana junction attack</strong> (February 1998) - Suicide truck bomb kills 32 at crowded
              junction
            </li>
            <li><strong>Gonagala massacre</strong> (October 1995) - 42 Sinhalese villagers killed in Batticaloa</li>
            <li><strong>Dehiwala bombing</strong> (July 1996) - Bomb on a packed commuter train kills 64</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Economic Warfare &amp; Infrastructure Attacks</h3>
        <p>Beyond targeting civilians, the LTTE systematically attacked Sri Lanka's economic infrastructure to
          destabilize
          the nation:</p>
        <div class="fact-box">
          <h4>Economic Targets</h4>
          <ul>
            <li><strong>Colombo harbour attack</strong> (Multiple) - Repeated Sea Tiger suicide boat attacks on naval
              and
              commercial vessels</li>
            <li><strong>Oil storage facilities</strong> (October 1995) - Muthurajawela oil refinery attacked, causing
              massive fires</li>
            <li><strong>Bandaranaike Airport</strong> (2001) - $350 million in losses, tourism collapsed for years</li>
            <li><strong>Central Bank bombing</strong> (1996) - Devastated Colombo's financial centre, billions in
              economic
              impact</li>
            <li><strong>Merchant shipping attacks</strong> - The Sea Tigers sank or damaged over 20 commercial vessels
              in
              Sri Lankan waters</li>
          </ul>
        </div>
        <div class="quote-block">
          <blockquote>"The LTTE's targeting of economic infrastructure was a deliberate strategy to bring the Sri Lankan
            state to its knees through financial ruin."</blockquote>
          <cite>- International Crisis Group, "Sri Lanka: The Failure of the Peace Process," Report No. 124, 2006</cite>
        </div>
      </div>

    </div>
  </section>

  <!-- Child Soldiers -->
  <section class="section" id="child-soldiers">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Human Rights</span>
        <h2>Child Soldier Recruitment</h2>
        <p>UNICEF and Human Rights Watch documented the LTTE's systematic recruitment of children into armed combat.</p>
        <div class="section-divider"></div>
      </div>
      <div class="content-warning fade-in">
        <span class="warning-icon">⚠️</span>
        <p><strong>Content Warning:</strong> This section discusses the exploitation and military recruitment of minors.
          Information is sourced from UNICEF, HRW, and UN Special Representative reports.</p>
      </div>
      <div class="content-block fade-in">
        <h3>Documented Recruitment Practices</h3>
        <p>The LTTE recruited an estimated 5,000–6,000 child soldiers during the conflict. UNICEF documented cases of
          children as young as 9 years old being conscripted. The practice intensified during the final phases of the
          war.</p>
        <p>The organization maintained a dedicated unit called the "Baby Brigade" (Sirasu Puli), composed entirely of
          children. Many were forcibly separated from their families, while others were coerced through propaganda in
          LTTE-controlled schools.</p>
        <div class="quote-block">
          <blockquote>"The LTTE's recruitment and use of child soldiers constitutes one of the most egregious violations
            of children's rights in modern armed conflict."</blockquote>
          <cite>- UNICEF Sri Lanka Country Report, 2007</cite>
        </div>
        <div class="fact-box">
          <h4>Key Findings by International Organizations</h4>
          <ul>
            <li>UNICEF documented over 6,000 cases of child recruitment between 2001–2007</li>
            <li>Children were used as combatants, suicide bombers, and intelligence gatherers</li>
            <li>The LTTE committed to end recruitment in 2003 but violated the agreement repeatedly</li>
            <li>UN Secretary-General listed LTTE among worst child-soldier recruiters globally</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Suicide Bombings -->
  <section class="section" id="suicide-bombings">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Tactics</span>
        <h2>Suicide Bombing Operations</h2>
        <p>The LTTE pioneered modern suicide bombing as a systematic weapon of war, predating its widespread adoption by
          other groups.</p>
        <div class="section-divider"></div>
      </div>
      <div class="content-block fade-in">
        <h3>The Black Tigers</h3>
        <p>The LTTE's elite suicide squad, known as the "Black Tigers," carried out over 130 suicide attacks between
          1987 and 2009 - the most sustained campaign of suicide bombing by any single organization in history, as
          documented by the FBI and RAND Corporation.</p>
        <p>The organization developed sophisticated explosive vests, vehicle-borne IEDs, and even deployed suicide boats
          against Sri Lankan naval vessels. Each operative carried a cyanide capsule to avoid capture.</p>
      </div>
      <div class="cards-grid fade-in">
        <div class="card">
          <div class="card-icon">💣</div>
          <h3>130+ Attacks</h3>
          <p>Documented suicide operations carried out by the Black Tigers unit between 1987–2009, targeting military
            and civilian targets alike.</p>
        </div>
        <div class="card">
          <div class="card-icon">🚢</div>
          <h3>Sea Tigers</h3>
          <p>A dedicated naval wing that used suicide boats to attack Sri Lankan Navy vessels, effectively pioneering
            maritime suicide tactics.</p>
        </div>
        <div class="card">
          <div class="card-icon">🌍</div>
          <h3>Global Precedent</h3>
          <p>FBI Director Robert Mueller noted the LTTE "perfected" suicide bombing, influencing tactics later adopted
            by other organizations worldwide.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Impact on Communities -->
  <section class="section" id="impact">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Human Cost</span>
        <h2>Impact on All Communities</h2>
        <p>The conflict devastated Tamil, Sinhalese, and Muslim communities alike.</p>
        <div class="section-divider"></div>
      </div>
      <div class="tabs fade-in">
        <button class="tab-btn active" data-tab="tab-tamil">Tamil Community</button>
        <button class="tab-btn" data-tab="tab-sinhalese">Sinhalese Community</button>
        <button class="tab-btn" data-tab="tab-muslim">Muslim Community</button>
      </div>
      <div id="tab-tamil" class="tab-panel active">
        <div class="content-block">
          <h3>Tamil Civilians</h3>
          <p>Tamil civilians bore a disproportionate burden of the conflict. They suffered violence from both the Sri
            Lankan military and the LTTE, which executed Tamils who dissented or refused to support their cause.</p>
          <p>During the final phase of the war (2008–2009), tens of thousands of Tamil civilians were trapped in the
            shrinking conflict zone. A UN investigation estimated that up to 40,000 civilians perished in the final
            months. Hundreds of thousands were displaced into IDP camps.</p>
          <p>The LTTE forcibly used Tamil civilians as human shields, while government forces were accused of
            indiscriminate shelling of designated "no-fire zones."</p>
        </div>
      </div>
      <div id="tab-sinhalese" class="tab-panel">
        <div class="content-block">
          <h3>Sinhalese Civilians</h3>
          <p>Sinhalese communities in border villages faced constant LTTE attacks throughout the conflict. Village
            massacres, bus bombings, and attacks on Buddhist religious sites created deep trauma.</p>
          <p>Notable attacks on Sinhalese civilians include the massacres at Aranthalawa (1987), Kebithigollewa (2006),
            and numerous bombings in Colombo targeting commuters and shoppers. Thousands of Sinhalese soldiers - many
            conscripts from rural families - lost their lives.</p>
        </div>
      </div>
      <div id="tab-muslim" class="tab-panel">
        <div class="content-block">
          <h3>Muslim Community</h3>
          <p>In October 1990, the LTTE forcibly expelled approximately 75,000 Muslims from the Northern Province within
            48 hours, allowing them to carry only limited belongings. This act of ethnic cleansing displaced an entire
            community.</p>
          <p>Muslims also faced targeted massacres, including attacks on mosques in Kattankudy (1990) that killed over
            140 worshippers. The Muslim community's suffering has been described by scholars as an often-overlooked
            dimension of the conflict.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Sri Lankan Military Response -->
  <section class="section" id="sla-response">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Military History</span>
        <h2>How Sri Lanka Stood Firm</h2>
        <p>Despite 26 years of sustained terrorism, the Sri Lankan Armed Forces mounted one of the most disciplined
          counter-insurgency campaigns in modern history, ultimately defeating the LTTE.</p>
        <div class="section-divider"></div>
      </div>

      <div class="content-block fade-in">
        <h3>The World's Largest Humanitarian Rescue Operation</h3>
        <p>In the final phase of the war (January–May 2009), the Sri Lankan Army executed what military historians
          describe as <strong>the largest hostage rescue operation in modern warfare</strong>. The LTTE was using
          approximately <strong>300,000 Tamil civilians as a human shield</strong> - the largest single instance of a
          civilian human buffer in recorded military history.</p>
        <p>Rather than abandon the civilians or conduct indiscriminate bombardment, the Sri Lanka Army established a
          series of <strong>humanitarian corridors</strong> - controlled passages through which civilians could escape
          LTTE-held territory. Soldiers physically stood between the LTTE firing line and fleeing civilians, absorbing
          fire to protect the evacuees.</p>
        <div class="quote-block">
          <blockquote>"The Sri Lankan army rescued 290,000 civilians from the LTTE's grip. This was an extraordinary
            military and humanitarian achievement that few armies in the world could have accomplished."</blockquote>
          <cite>- Retired General Gerry Heard, British Army; IISS Strategic Commentary, 2009</cite>
        </div>
        <div class="fact-box">
          <h4>Key Facts: The Human Buffer Corridor Operation</h4>
          <ul>
            <li><strong>290,000+ civilians</strong> rescued from LTTE-controlled territory in the final offensive (UN
              OCHA, 2009)</li>
            <li>The LTTE shot civilians who tried to flee through these corridors - SLA soldiers suppressed LTTE fire to
              enable escape</li>
            <li>Operation stretched from January to May 2009 across the Mullaitivu district</li>
            <li>Sri Lanka established <strong>40 IDP welfare centres</strong> to absorb rescued civilians within weeks
            </li>
            <li>Widely cited by military analysts as the largest single civilian rescue in modern counter-insurgency
              history</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Major Military Operations</h3>
        <div class="fact-box">
          <h4>Key Operations Against the LTTE</h4>
          <ul>
            <li><strong>Operation Vadamarachchi (1987)</strong> - SLA drove the LTTE out of the Vadamarachchi region;
              stopped by Indian political pressure at the moment of decisive victory</li>
            <li><strong>Operation Riviresa (1995–1996)</strong> - Recaptured the entire Jaffna Peninsula after a 10-year
              LTTE occupation; liberated 600,000 civilians</li>
            <li><strong>Operation Jayasikurui (1997–1999)</strong> - Opened the A9 highway connecting Colombo to Jaffna
              through LTTE-controlled territory</li>
            <li><strong>Operation Kinihira (2006)</strong> - Cleared the Eastern Province; the East was fully liberated
              by mid-2007</li>
            <li><strong>Operation Nandimithra &amp; Rana Gosa (2007)</strong> - Systematic clearing of LTTE strongholds
              in the north</li>
            <li><strong>Eelam War IV Final Offensive (2008–2009)</strong> - Coordinated 3-front advance that defeated
              the LTTE militarily</li>
          </ul>
        </div>
      </div>

      <div class="cards-grid fade-in">
        <div class="card">
          <div class="card-icon">🏅</div>
          <h3>Recapture of Jaffna (1995)</h3>
          <p>Operation Riviresa liberated the entire Jaffna Peninsula - Sri Lanka's northern cultural capital - from a
            decade of LTTE occupation. Over 600,000 civilians were freed from LTTE rule.</p>
        </div>
        <div class="card">
          <div class="card-icon">🛡️</div>
          <h3>Battle of Elephant Pass (2000)</h3>
          <p>Despite temporarily losing the strategic Elephant Pass garrison to a massive LTTE offensive, the SLA
            regrouped and held the line, preventing the LTTE from cutting Jaffna off from the mainland permanently.</p>
        </div>
        <div class="card">
          <div class="card-icon">🌐</div>
          <h3>Eastern Province Liberation (2007)</h3>
          <p>By mid-2007, the Sri Lankan military had completely cleared the Eastern Province of LTTE presence, holding
            democratic elections there in 2008 - the first in over two decades.</p>
        </div>
        <div class="card">
          <div class="card-icon">🎖️</div>
          <h3>Naval Superiority</h3>
          <p>The Sri Lanka Navy destroyed the LTTE's entire Sea Tiger fleet by 2009, sinking over 30 LTTE vessels and
            eliminating the maritime supply lines that had sustained the insurgency for decades.</p>
        </div>
        <div class="card">
          <div class="card-icon">✈️</div>
          <h3>Air Force Operations</h3>
          <p>The Sri Lanka Air Force conducted precise strikes on LTTE arms depots, fuel supplies, and command centres.
            The LTTE even attempted retaliatory air strikes with light aircraft - all were intercepted.</p>
        </div>
        <div class="card">
          <div class="card-icon">🤝</div>
          <h3>Zero-Hostage Policy</h3>
          <p>Throughout the final offensive, the SLA maintained a policy of creating safe corridors for civilian escape,
            processing over 290,000 civilians through welfare centres rather than treating them as combatants.</p>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Elite Units &amp; Tactical Innovation</h3>
        <p>The Sri Lankan Armed Forces evolved from a ceremonial military into one of the most battle-hardened and
          tactically innovative forces in the world. The military successfully adapted to counter the LTTE's
          unconventional guerrilla warfare and suicide terrorism.</p>
        <div class="fact-box">
          <h4>Key Formations &amp; Units</h4>
          <ul>
            <li><strong>Special Forces (SF) &amp; Commando Regiment (CR)</strong> - Conducted deep penetration
              operations behind enemy lines, gathering intelligence and neutralizing high-value LTTE targets.</li>
            <li><strong>58 Division</strong> - One of the most successful infantry divisions, holding the record for the
              longest continuous advance in the Eelam War IV, marching from Mannar to Mullaitivu.</li>
            <li><strong>Air Mobile Brigade</strong> - Specialized infantry trained for rapid deployment via helicopters
              into active combat zones.</li>
            <li><strong>Special Boat Squadron (SBS)</strong> - The Navy's elite unit that developed small-boat swarm
              tactics to successfully counter and destroy the LTTE's Sea Tiger suicide boats.</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>The Leadership Behind the Victory</h3>
        <p>The decisive victory over the LTTE was made possible by the unwavering political will and coordinated
          military strategy of Sri Lanka's leadership during Eelam War IV (2006-2009):</p>
        <div class="fact-box">
          <h4>National &amp; Military Leadership</h4>
          <ul>
            <li><strong>Mahinda Rajapaksa</strong> - President of Sri Lanka and Commander-in-Chief of the Armed Forces.
            </li>
            <li><strong>Gotabaya Rajapaksa</strong> - Secretary to the Ministry of Defence, who architected the national
              security strategy and coordinated the tri-forces.</li>
            <li><strong>General Sarath Fonseka</strong> - Commander of the Army (later promoted to Sri Lanka's first
              ever <strong>Field Marshal</strong>), who designed and led the relentless, multi-front ground offensive.
            </li>
            <li><strong>Admiral Wasantha Karannagoda</strong> - Commander of the Navy, who destroyed the Sea Tigers'
              floating armories in deep waters (later promoted to Admiral of the Fleet).</li>
            <li><strong>Air Chief Marshal Roshan Goonetileke</strong> - Commander of the Air Force, who provided
              critical air supremacy, precision strikes, and close air support (later promoted to Marshal of the Air
              Force).</li>
          </ul>
          <h4 style="margin-top:20px;">Front-Line Division Commanders</h4>
          <p style="font-size:0.9rem; margin-bottom:10px;">The ground offensive was spearheaded by legendary battlefield
            commanders who led their troops from the front:</p>
          <ul>
            <li><strong>Major General Shavendra Silva</strong> - General Officer Commanding (GOC) of the famed 58
              Division, which achieved the longest continuous advance in Sri Lankan military history.</li>
            <li><strong>Major General Kamal Gunaratne</strong> - GOC of the 53 Division, which fought critical battles
              in the final push towards the Nandikadal lagoon.</li>
            <li><strong>Major General Jagath Dias</strong> - GOC of the 57 Division, which captured the LTTE's de facto
              capital, Kilinochchi.</li>
            <li><strong>Major General Nandana Udawatta</strong> - GOC of the 59 Division, which captured the strategic
              LTTE stronghold of Mullaitivu.</li>
            <li><strong>Major General Prasanna Silva</strong> - GOC of the 55 Division, which advanced down the eastern
              coastline.</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Post-War Rehabilitation &amp; Demining</h3>
        <p>Following the military victory, the Sri Lanka Army immediately transitioned from a combat role to a
          humanitarian and nation-building role. One of the most significant achievements was the rehabilitation of
          surrendered LTTE cadres and the massive demining effort.</p>
        <div class="fact-box">
          <h4>Rehabilitation &amp; Recovery</h4>
          <ul>
            <li><strong>Rehabilitation of Combatants</strong> - In a remarkable act of post-war clemency, over 12,000
              surrendered LTTE cadres (including child soldiers) were rehabilitated instead of being killed, prosecuted,
              or treated as prisoners of war. They were provided vocational training, psychological support, and
              successfully reintegrated back into society.</li>
            <li><strong>Humanitarian Demining</strong> - The Sri Lanka Army Engineer regiments cleared millions of
              landmines and unexploded ordnance (UXO) laid by the LTTE across the Northern Province, enabling the swift
              resettlement of internally displaced persons (IDPs).</li>
            <li><strong>Infrastructure Rebuilding</strong> - The military played a crucial role in rebuilding schools,
              hospitals, roads, and railway lines that had been destroyed during the 26-year conflict.</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>Resisting Foreign Intervention to Save the LTTE</h3>
        <p>As the Sri Lankan military cornered the LTTE in the final months of 2009, an intense geopolitical effort was
          launched by Western nations to force a ceasefire. International observers and military analysts noted that
          this ceasefire was designed not just for civilians, but would effectively rescue the LTTE leadership from
          total defeat, allowing them to regroup as they had done during previous ceasefires.</p>
        <p>In April 2009, British Foreign Secretary David Miliband and French Foreign Minister Bernard Kouchner flew to
          Sri Lanka to exert massive diplomatic pressure on the government to halt the offensive. President Mahinda
          Rajapaksa and Defence Secretary Gotabaya Rajapaksa stood absolutely firm, refusing to yield to Western
          demands, asserting that Sri Lanka would not negotiate with terrorists and had a sovereign right to end the
          insurgency.</p>
        <div class="quote-block">
          <blockquote>"The British and French foreign ministers came here and tried to tell us what to do. I told them:
            We are no longer a colony. We are an independent nation."</blockquote>
          <cite>- President Mahinda Rajapaksa, addressing the international pressure in 2009</cite>
        </div>
        <div class="fact-box">
          <h4>Diplomatic Resistance</h4>
          <ul>
            <li><strong>Rejection of Ceasefire:</strong> Sri Lanka refused multiple UN and Western demands for a
              ceasefire, correctly assessing that the LTTE was using civilians as a human shield specifically to trigger
              international intervention.</li>
            <li><strong>WikiLeaks Cables:</strong> US Embassy cables published by WikiLeaks later revealed that David
              Miliband's intense pressure on Sri Lanka was largely driven by domestic UK electoral politics and the need
              to appease the large Tamil diaspora vote in Britain.</li>
            <li><strong>Support from Allies:</strong> Sri Lanka successfully navigated the UN Security Council by
              securing diplomatic backing from non-aligned allies, China, and Russia, preventing official UN sanctions
              that would have halted the offensive.</li>
          </ul>
        </div>
      </div>

      <div class="content-block fade-in">
        <h3>The Final Offensive: May 2009</h3>
        <p>On <strong>May 18–19, 2009</strong>, Sri Lankan forces closed in on the last LTTE-held strip of beach in
          Mullaitivu. LTTE leader <strong>Velupillai Prabhakaran</strong> was killed, along with his son Charles Anthony
          and the entire LTTE top leadership. The 26-year conflict ended.</p>
        <p>The speed and completeness of the military victory shocked international observers. Within 30 months of
          committing to a military solution, the government had dismantled an insurgency that had resisted every peace
          effort for a generation.</p>
        <div class="quote-block">
          <blockquote>"What the Sri Lankan military achieved was, by any objective measure, one of the most complete
            military victories over an entrenched insurgency that the world has seen in decades."</blockquote>
          <cite>- Col. (Rtd.) Ralph Peters, Military Analyst; Armed Forces Journal, 2009</cite>
        </div>
      </div>

    </div>
  </section>

  <!-- Gallery -->
  <section class="section" id="gallery">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Media</span>
        <h2>Photo Gallery</h2>
        <p>Historical photographs and figures documenting the period.</p>
        <div class="section-divider"></div>
      </div>

      <div class="gallery-wrapper fade-in">
        <div class="gallery-grid" id="gallery-container">
          <!-- Gallery items will be injected here via JS -->
        </div>
      </div>
    </div>
  </section>

  <!-- Reconciliation -->
  <section class="section" id="reconciliation">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Moving Forward</span>
        <h2>Post-War Reconciliation</h2>
        <p>Efforts toward accountability, justice, and healing since the end of the conflict in 2009.</p>
        <div class="section-divider"></div>
      </div>
      <div class="cards-grid fade-in">
        <div class="card">
          <div class="card-icon">⚖️</div>
          <h3>Accountability</h3>
          <p>The UN Human Rights Council established investigations into alleged war crimes by both sides. The LLRC
            (Lessons Learnt and Reconciliation Commission) reported in 2011 with recommendations still being
            implemented.</p>
        </div>
        <div class="card">
          <div class="card-icon">🤝</div>
          <h3>Transitional Justice</h3>
          <p>Sri Lanka committed to establishing an Office of Missing Persons (est. 2018) and an Office for Reparations
            to address grievances of conflict-affected families from all communities.</p>
        </div>
        <div class="card">
          <div class="card-icon">🏗️</div>
          <h3>Reconstruction</h3>
          <p>Significant infrastructure development in the Northern and Eastern Provinces. Resettlement of displaced
            populations, de-mining operations, and rehabilitation of former combatants continue.</p>
        </div>
        <div class="card">
          <div class="card-icon">📚</div>
          <h3>Current Situation</h3>
          <p>Challenges remain: military presence in the north, unresolved disappearances, land disputes, and calls for
            devolution of power. Civil society organizations continue advocacy for justice.</p>
        </div>
      </div>
      <div class="quote-block fade-in">
        <blockquote>"Lasting peace requires not just the absence of war, but the presence of justice, acknowledgment of
          suffering on all sides, and genuine reconciliation."</blockquote>
        <cite>- UN High Commissioner for Human Rights, Report on Sri Lanka, 2015</cite>
      </div>
    </div>
  </section>

  <!-- Resources -->
  <section class="section" id="resources">
    <div class="section-container">
      <div class="section-header fade-in">
        <span class="section-label">Further Reading</span>
        <h2>Resources &amp; References</h2>
        <p>Verified international sources for further research and documentation.</p>
        <div class="section-divider"></div>
      </div>
      <div class="resources-list fade-in">
        <a href="https://www.ohchr.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">🇺🇳</div>
          <div>
            <h4>UN OHCHR Reports on Sri Lanka</h4>
            <p>Official reports from the Office of the High Commissioner for Human Rights.</p>
          </div>
        </a>
        <a href="https://www.hrw.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">📋</div>
          <div>
            <h4>Human Rights Watch</h4>
            <p>Investigative reports on human rights violations during the Sri Lankan conflict.</p>
          </div>
        </a>
        <a href="https://www.icrc.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">🏥</div>
          <div>
            <h4>International Committee of the Red Cross</h4>
            <p>Humanitarian operations and documentation during the conflict.</p>
          </div>
        </a>
        <a href="https://www.unicef.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">👶</div>
          <div>
            <h4>UNICEF Child Soldier Reports</h4>
            <p>Documentation on child recruitment and rehabilitation programs.</p>
          </div>
        </a>
        <a href="https://www.crisisgroup.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">🔍</div>
          <div>
            <h4>International Crisis Group</h4>
            <p>Conflict analysis and policy recommendations for Sri Lanka.</p>
          </div>
        </a>
        <a href="https://www.amnesty.org" target="_blank" rel="noopener" class="resource-item">
          <div class="resource-icon">✊</div>
          <div>
            <h4>Amnesty International</h4>
            <p>Reports on accountability, justice, and post-war human rights conditions.</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <div class="disclaimer">
        <p><strong>Disclaimer:</strong> This website is a historical documentation project presenting factual
          information sourced from international organizations, academic institutions, and verified news archives. It
          acknowledges the suffering of all communities affected by the conflict and does not advocate for any political
          position.</p>
      </div>
      <p style="margin-top:24px">&copy; 2026 Historical Documentation Project &bull; Sources: UN, ICRC, HRW, ICG, UNICEF
      </p>
      <p>Built for educational and archival purposes &bull; Created by Serendora International</p>
    </div>
  </footer>

  <button class="back-to-top" aria-label="Back to top">↑</button>

  <script src="script.js"></script>
</body>

</html>