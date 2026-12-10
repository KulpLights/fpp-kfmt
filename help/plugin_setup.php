<p>
This plugin runs a QN8027 FM transmitter - the KulpLights K-FMT, or another QN8027 board behind a
CP2112 USB bridge or on the board's own I2C bus. It broadcasts whatever audio FPP plays and sends RDS text so radios can show
the station name and the current song. Settings marked <i>(Advanced)</i> only appear when FPP's
<b>User Interface Level</b> is Advanced or higher. Changes take effect as soon as they are saved;
changing the frequency briefly takes the carrier down while the transmitter is brought up again.
</p>

<h3>Radio settings</h3>
<ul>
<li><b>FM Frequency</b> &mdash; the channel to broadcast on. Choose one that is clear where you are;
<a href="https://radio-locator.com/cgi-bin/vacant" target="_blank" rel="noopener noreferrer">radio-locator.com</a>
lists the vacant ones for your area.</li>
<li><b>Preemphasis</b> &mdash; must match the radios in your region: 75&micro;s in North America,
50&micro;s in Europe, Australia and Japan. A mismatch makes audio sound dull or harsh.</li>
<li><b>Playlist Idle Behavior</b> &mdash; what happens while no playlist is playing.
  <ul>
  <li><b>Leave Alone</b> &mdash; the carrier stays on and audio is passed through as normal.</li>
  <li><b>Mute</b> &mdash; the carrier stays on, silent, so radios stay tuned and keep showing the RDS text.</li>
  <li><b>Disable Carrier</b> &mdash; the transmitter is switched off until a playlist starts.</li>
  </ul></li>
<li><b>Transmit Power</b> &mdash; which control appears depends on the board, which the plugin
reads when it connects.
  <ul>
  <li>On a <b>K-FMT</b> board it is <b>High</b> or <b>Low</b>: the amplifier after the transmitter
  chip runs at full output or below it (about 18&nbsp;dB lower on the original board, about
  10&nbsp;dB on a 1.1 board). Low is for a smaller coverage area.</li>
  <li>On other QN8027 boards it is <b>1 to 100</b>, spread across the chip's range of about 83 to
  117&nbsp;dB&micro;V. Higher reaches further but also distorts more.</li>
  </ul></li>
</ul>

<h4>Audio input (Advanced)</h4>
<p>These set how loud the broadcast is, not how far it reaches - use Transmit Power for range.</p>
<ul>
<li><b>TX Input Buffer Gain</b> &mdash; 0 to 5, in 3&nbsp;dB steps; at 20k impedance, 3 is 0&nbsp;dB.
Adjust this first: raise it if audio is quiet on the radio, lower it if it distorts.</li>
<li><b>Audio Input Impedance</b> &mdash; really a coarse volume control: each step down adds
6&nbsp;dB (5k loudest, 40k quietest). Any line-out, headphone or USB sound-card output drives all
four. Leave it at 20k, and drop to 10k or 5k only if audio is still quiet with the buffer gain
at 5.</li>
<li><b>TX Digital Gain</b> &mdash; 0 to 2&nbsp;dB, a fine loudness trim. Too much distorts loud
passages.</li>
</ul>

<h3>RDS settings</h3>
<ul>
<li><b>RDS</b> &mdash; turns RDS on or off. Off leaves the audio unchanged, but radios show no text.</li>
<li><b>Program Type</b> &mdash; the genre radios show and use for searching. North America and
Europe give the same number different names.</li>
<li><b>Station Code</b> &mdash; identifies the station to radios, which file what they show under
it. Four characters: a US-style call sign starting with W or K (converted to an RDS code the US
way), or else four hex digits. Use a different one from any other transmitter nearby.</li>
<li><b>Station ID</b> &mdash; the short station name, sent as 8-character screens that radios step
through, one every <b>Station ID Display Time</b> seconds. It can include song details; see below.</li>
<li><b>Station Name</b>, <b>Station URL</b> &mdash; shown as the longer text line (RadioText) while
nothing is playing, and tagged with RT+ so radios that support it can show them separately.</li>
<li><b>After Hours Track Info</b> &mdash; while no playlist runs, take the title and artist from
the After Hours Music Player's stream. Only shown when that plugin is installed.</li>
</ul>

<h4>The longer text line (RadioText)</h4>
<p>
While a song plays, the plugin fills RadioText itself as <i>Title - Artist - Album</i>, with RT+
tags so radios that support it can show each part on its own. A file with no title tag uses its
file name, without the extension. While nothing plays, it shows <i>Station Name - Station URL</i>.
</p>

<h3>Station ID templates</h3>
<p>
The Station ID can include details of the song that is playing. They are filled in as each song
starts, and cleared when the playlist stops.
</p>

<div class='fppTableWrapper fppTableWrapperAsTable'>
<div class='fppTableContents'>
<table class="fppTable">
<thead><tr><th>Token</th><th>Replaced by</th></tr></thead>
<tbody>
<tr><td><code>{Title}</code></td><td>The song title. A file with no title tag uses its file name, without the extension.</td></tr>
<tr><td><code>{Artist}</code></td><td>The artist.</td></tr>
<tr><td><code>{Album}</code></td><td>The album.</td></tr>
<tr><td><code>{Genre}</code></td><td>The genre.</td></tr>
<tr><td><code>{Track}</code></td><td>The track number.</td></tr>
<tr><td><code>{Length}</code></td><td>The song's length, as minutes:seconds (<code>3:05</code>).</td></tr>
</tbody>
</table>
</div>
</div>

<p>The details come from the media file's tags. A detail the file does not have is empty.</p>

<div class='fppTableWrapper fppTableWrapperAsTable'>
<div class='fppTableContents'>
<table class="fppTable">
<thead><tr><th>Write</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td><code>[ ... ]</code></td><td>Optional part. It is left out when none of the tokens inside it has a value,
so the text around a missing detail disappears with it. Text in brackets with no tokens in it is
shown only while a song is playing.</td></tr>
<tr><td><code>|</code></td><td>Fill with spaces to the start of the next 8-character screen, so a word is not
split across two screens.</td></tr>
<tr><td><code>\</code></td><td>Send the next character as it is, for a literal <code>[</code>, <code>]</code>,
<code>{</code>, <code>}</code>, <code>|</code> or <code>\</code>.</td></tr>
</tbody>
</table>
</div>
</div>

<h4>Examples</h4>
<p>For a song titled <i>Silent Night</i>, and with nothing playing:</p>
<div class='fppTableWrapper fppTableWrapperAsTable'>
<div class='fppTableContents'>
<table class="fppTable">
<thead><tr><th>Station ID</th><th>Silent Night</th><th>Nothing playing</th></tr></thead>
<tbody>
<tr><td><code>Merry|Christmas</code></td><td colspan="2"><code>Merry&nbsp;&nbsp;&nbsp;</code> then <code>Christma</code>, <code>s</code></td></tr>
<tr><td><code>Holiday|[{Title}]</code></td><td><code>Holiday&nbsp;</code> then <code>Silent N</code>, <code>ight</code></td><td><code>Holiday&nbsp;</code></td></tr>
<tr><td><code>Holiday|[Now|playing]</code></td><td><code>Holiday&nbsp;</code>, <code>Now&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</code>, <code>playing&nbsp;</code></td><td><code>Holiday&nbsp;</code></td></tr>
</tbody>
</table>
</div>
</div>

<p>
The preview under Station ID shows the screens a radio steps through while nothing is playing.
RDS has its own character set. Most accented letters are sent as they are; curly quotes and
dashes become plain ones, letters RDS lacks become <code>?</code>, and emoji and other symbols are
dropped.
</p>

<h3>FPP commands</h3>
<ul>
<li><b>KFMT Station ID</b> &mdash; replaces the Station ID for a while, for example from a playlist
or schedule ("Back in 10 minutes"). It takes the same tokens as the setting.</li>
<li><b>KFMT RDS Text</b> &mdash; replaces the RadioText, sent exactly as typed in place of the song
or station details.</li>
</ul>
<p>Run either with an empty value to go back to the configured text.</p>

<h3>Transmitter Status</h3>
<ul>
<li><b>Adapter</b> &mdash; whether the USB bridge is connected. If it is unplugged or the bus
fails, the plugin reconnects on its own when it comes back.</li>
<li><b>Channel</b> &mdash; the frequency the chip is tuned to.</li>
<li><b>FSM</b> &mdash; the chip's own state: <b>Transmitting</b> when it is on the air,
<b>Idle</b> or <b>PA Off</b> when it is not.</li>
<li><b>Carrier</b> &mdash; on, on (muted), or off.</li>
<li><b>Antenna Tuning</b> (not shown for K-FMT boards) &mdash; the chip's antenna tuning register.
The chip gives no readable measure of how good the match is, so judge it with a receiver.
<b>Retune Antenna</b> re-runs the chip's calibration; do that after moving the antenna or its
enclosure, and not during a show.</li>
<li><b>Audio peak</b> &mdash; the loudest input level since it was last cleared, 0 to 15. It holds
its highest reading, so it shows that audio has reached the chip, not the level right now.
<b>Clear Audio Peak</b> resets it. Reaching 15 does <b>not</b> mean the audio clipped: loud music
normally reaches it while the broadcast is still within the FM limit and undistorted. Lowering the
gain just because it shows 15 makes the station quieter for nothing; judge distortion by
listening on a radio.</li>
</ul>

<h3>Troubleshooting</h3>
<ul>
<li><b>Adapter shows Disconnected</b>: check the USB cable and that the board has power.</li>
<li><b>Status keeps showing Reconnecting</b>, or the FPP log shows <code>Freq: 0.0 MHz</code>: the
bridge is connected but the transmitter chip is not answering or never came up.</li>
<li><b>Odd or changing readings when probing the chip by hand</b>: FPP holds the device while the
plugin is loaded, so stop FPP before running any other tool against it, or both read nonsense.</li>
<li><b>Radios show the wrong name or mix up stations</b>: give this transmitter a different
<b>Station Code</b> from any other one nearby.</li>
<li><b>Audio quiet or distorted</b>: adjust <b>TX Input Buffer Gain</b> first, then Audio Input
Impedance; Transmit Power changes range, not loudness. Go by what you hear on a radio, not by
the Audio peak reading.</li>
</ul>
