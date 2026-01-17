<?php
$school   = "HOGWARTS SCHOOL OF WITCHCRAFT AND WIZARDRY";
$fullName = "XIAO REVE";
$sample   = " Learning PHP is MAGIC and powerful! ";
?>

<?php include "header.php"; ?>

<table>
  <tr>
    <th>#</th>
    <th>Function</th>
    <th>Description</th>
    <th>Result</th>
  </tr>

  <!-- CHANGING CASE -->
  <tr>
    <td>1</td>
    <td>strtolower()</td>
    <td>Convert to lowercase</td>
    <td><?= strtolower($school); ?></td>
  </tr>
  <tr>
    <td>2</td>
    <td>strtoupper()</td>
    <td>Convert to uppercase</td>
    <td><?= strtoupper($school); ?></td>
  </tr>
  <tr>
    <td>3</td>
    <td>ucwords()</td>
    <td>Capitalize words</td>
    <td><?= ucwords(strtolower($school)); ?></td>
  </tr>

  <!-- COUNTING -->
  <tr>
    <td>4</td>
    <td>strlen()</td>
    <td>Number of characters</td>
    <td><?= strlen($fullName); ?></td>
  </tr>
  <tr>
    <td>5</td>
    <td>str_word_count()</td>
    <td>Number of words</td>
    <td><?= str_word_count($fullName); ?></td>
  </tr>

  <!-- REMOVING & REPLACING -->
  <tr>
    <td>6</td>
    <td>ltrim()</td>
    <td>Remove whitespace from left</td>
    <td><?= ltrim($sample); ?></td>
  </tr>
  <tr>
    <td>7</td>
    <td>rtrim()</td>
    <td>Remove whitespace from right</td>
    <td><?= rtrim($sample); ?></td>
  </tr>
  <tr>
    <td>8</td>
    <td>trim()</td>
    <td>Remove whitespace (both sides)</td>
    <td><?= trim($sample); ?></td>
  </tr>
  <tr>
    <td>9</td>
    <td>str_replace()</td>
    <td>Replace text</td>
    <td><?= str_replace("MAGIC", "AWESOME", $sample); ?></td>
  </tr>
  <tr>
    <td>10</td>
    <td>str_ireplace()</td>
    <td>Case-insensitive replace</td>
    <td><?= str_ireplace("php", "PHP 8", $sample); ?></td>
  </tr>
  <tr>
    <td>11</td>
    <td>str_repeat()</td>
    <td>Repeat string</td>
    <td><?= str_repeat("HP ", 3); ?></td>
  </tr>

  <!-- OTHER USEFUL FUNCTIONS -->
  <tr>
    <td>12</td>
    <td>substr()</td>
    <td>Extract part of a string</td>
    <td><?= substr($sample, 3, 15); ?></td>
  </tr>
  <tr>
    <td>13</td>
    <td>strpos()</td>
    <td>Find position of text</td>
    <td><?= strpos($sample, "PHP"); ?></td>
  </tr>
  <tr>
    <td>14</td>
    <td>strrev()</td>
    <td>Reverse string</td>
    <td><?= strrev($sample); ?></td>
  </tr>
  <tr>
    <td>15</td>
    <td>addslashes()</td>
    <td>Escape special characters</td>
    <td><?= addslashes("HP's power is \"amazing\""); ?></td>
  </tr>
  <tr>
    <td>16</td>
    <td>str_pad()</td>
    <td>Pad a string</td>
    <td><?= str_pad("HP", 10, "*"); ?></td>
  </tr>
  <tr>
    <td>17</td>
    <td>chunk_split()</td>
    <td>Split string into chunks</td>
    <td><?= chunk_split("WIZARD", 2, "-"); ?></td>
  </tr>
  <tr>
    <td>18</td>
    <td>strcmp()</td>
    <td>Compare two strings</td>
    <td><?= strcmp("HP", "hp"); ?></td>
  </tr>
  <tr>
    <td>19</td>
    <td>str_shuffle()</td>
    <td>Shuffle characters</td>
    <td><?= str_shuffle("RAVENCLAW"); ?></td>
  </tr>
  <tr>
    <td>20</td>
    <td>str_contains()</td>
    <td>Check if string contains text</td>
    <td><?= str_contains($sample, "PHP") ? "Yes" : "No"; ?></td>
  </tr>

</table>

<?php include "footer.php"; ?>
