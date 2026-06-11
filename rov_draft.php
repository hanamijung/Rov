<?php
// ============================================================
//  ROV Draft Tool — Single File PHP (No Database)
//  ระบบดราฟ ROV พร้อมวิเคราะห์และดราฟแก้
// ============================================================
session_start();

// ── Hero Data ────────────────────────────────────────────────
$HEROES = [
  // id, name, role, tier, dmg, tank, cc, sup, mobile, counters[], countered_by[]
  // TANK
  ['id'=>'thane',       'name'=>'Thane',        'role'=>'Tank',     'tier'=>'S', 'dmg'=>4,'tank'=>9,'cc'=>8,'sup'=>5,'mobile'=>4, 'counters'=>['butterfly','tulen','florentino'], 'countered_by'=>['maloch','lorion']],
  ['id'=>'ormarr',      'name'=>'Ormarr',       'role'=>'Tank',     'tier'=>'S', 'dmg'=>5,'tank'=>9,'cc'=>9,'sup'=>4,'mobile'=>3, 'counters'=>['kriknak','wiro','raz'],           'countered_by'=>['tulen','ignis']],
  ['id'=>'maloch',      'name'=>'Maloch',        'role'=>'Tank',     'tier'=>'A', 'dmg'=>6,'tank'=>8,'cc'=>7,'sup'=>3,'mobile'=>4, 'counters'=>['mage_all','lorion'],              'countered_by'=>['florentino','murad']],
  ['id'=>'chaugnar',    'name'=>'Chaugnar',      'role'=>'Tank',     'tier'=>'A', 'dmg'=>3,'tank'=>8,'cc'=>8,'sup'=>7,'mobile'=>3, 'counters'=>['assassin_all'],                  'countered_by'=>['tulen','natalya']],
  ['id'=>'taara',       'name'=>'Taara',         'role'=>'Tank',     'tier'=>'B', 'dmg'=>6,'tank'=>9,'cc'=>5,'sup'=>2,'mobile'=>5, 'counters'=>['marksman_all'],                   'countered_by'=>['kriknak','zephys']],
  ['id'=>'xeniel',      'name'=>'Xeniel',        'role'=>'Tank',     'tier'=>'B', 'dmg'=>2,'tank'=>8,'cc'=>6,'sup'=>8,'mobile'=>4, 'counters'=>['assassin_all'],                  'countered_by'=>['wiro','raz']],
  ['id'=>'grakk',       'name'=>'Grakk',         'role'=>'Tank',     'tier'=>'S', 'dmg'=>4,'tank'=>8,'cc'=>10,'sup'=>4,'mobile'=>5,'counters'=>['butterfly','florentino','murad'],'countered_by'=>['tulen','natalya']],
  ['id'=>'baldum',      'name'=>'Baldum',        'role'=>'Tank',     'tier'=>'A', 'dmg'=>3,'tank'=>9,'cc'=>9,'sup'=>5,'mobile'=>4, 'counters'=>['marksman_all','kriknak'],         'countered_by'=>['ignis','zata']],
  ['id'=>'dirak',       'name'=>'Dirak',         'role'=>'Tank',     'tier'=>'A', 'dmg'=>5,'tank'=>8,'cc'=>8,'sup'=>3,'mobile'=>5, 'counters'=>['mage_all','assassin_all'],        'countered_by'=>['florentino','naked']],
  ['id'=>'ybneth',      'name'=>'Ybneth',        'role'=>'Tank',     'tier'=>'B', 'dmg'=>4,'tank'=>9,'cc'=>7,'sup'=>4,'mobile'=>3, 'counters'=>['fighter_all'],                   'countered_by'=>['tulen','butterfly']],
  ['id'=>'arduin',      'name'=>'Arduin',        'role'=>'Tank',     'tier'=>'B', 'dmg'=>5,'tank'=>8,'cc'=>6,'sup'=>3,'mobile'=>5, 'counters'=>['mage_all'],                      'countered_by'=>['florentino','murad']],
  ['id'=>'skud',        'name'=>'Skud',          'role'=>'Tank',     'tier'=>'A', 'dmg'=>5,'tank'=>8,'cc'=>7,'sup'=>3,'mobile'=>6, 'counters'=>['kriknak','wiro'],                 'countered_by'=>['natalya','annette']],
  ['id'=>'keera_tank',  'name'=>'Keera',         'role'=>'Tank',     'tier'=>'B', 'dmg'=>4,'tank'=>7,'cc'=>6,'sup'=>3,'mobile'=>6, 'counters'=>['assassin_all'],                  'countered_by'=>['tulen','ignis']],
  // FIGHTER
  ['id'=>'butterfly',   'name'=>'Butterfly',     'role'=>'Fighter',  'tier'=>'S', 'dmg'=>9,'tank'=>4,'cc'=>3,'sup'=>1,'mobile'=>10,'counters'=>['mage_all','marksman_all'],        'countered_by'=>['grakk','ormarr','natalya']],
  ['id'=>'zephys',      'name'=>'Zephys',        'role'=>'Fighter',  'tier'=>'S', 'dmg'=>9,'tank'=>4,'cc'=>4,'sup'=>1,'mobile'=>8, 'counters'=>['tank_all','fighter_all'],         'countered_by'=>['butterfly','kriknak']],
  ['id'=>'lubu',        'name'=>'Lu Bu',         'role'=>'Fighter',  'tier'=>'A', 'dmg'=>8,'tank'=>6,'cc'=>5,'sup'=>1,'mobile'=>6, 'counters'=>['marksman_all','mage_all'],        'countered_by'=>['butterfly','murad']],
  ['id'=>'naked',       'name'=>'Naked',         'role'=>'Fighter',  'tier'=>'A', 'dmg'=>8,'tank'=>5,'cc'=>6,'sup'=>2,'mobile'=>7, 'counters'=>['tank_all'],                      'countered_by'=>['tulen','butterfly']],
  ['id'=>'florentino',  'name'=>'Florentino',    'role'=>'Fighter',  'tier'=>'S', 'dmg'=>9,'tank'=>4,'cc'=>4,'sup'=>1,'mobile'=>9, 'counters'=>['mage_all','marksman_all','tank_all'],'countered_by'=>['grakk','ormarr']],
  ['id'=>'qi',          'name'=>'Qi',            'role'=>'Fighter',  'tier'=>'A', 'dmg'=>7,'tank'=>5,'cc'=>7,'sup'=>3,'mobile'=>7, 'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['tulen','moren']],
  ['id'=>'omen',        'name'=>'Omen',          'role'=>'Fighter',  'tier'=>'S', 'dmg'=>8,'tank'=>5,'cc'=>6,'sup'=>2,'mobile'=>7, 'counters'=>['tank_all','fighter_all'],         'countered_by'=>['butterfly','kriknak']],
  ['id'=>'liliana',     'name'=>'Liliana',       'role'=>'Fighter',  'tier'=>'B', 'dmg'=>7,'tank'=>5,'cc'=>5,'sup'=>3,'mobile'=>7, 'counters'=>['mage_all'],                      'countered_by'=>['butterfly','tulen']],
  ['id'=>'murad',       'name'=>'Murad',         'role'=>'Fighter',  'tier'=>'S', 'dmg'=>9,'tank'=>4,'cc'=>3,'sup'=>1,'mobile'=>9, 'counters'=>['mage_all','marksman_all'],        'countered_by'=>['grakk','ormarr','natalya']],
  ['id'=>'ryoma',       'name'=>'Ryoma',         'role'=>'Fighter',  'tier'=>'A', 'dmg'=>8,'tank'=>5,'cc'=>4,'sup'=>2,'mobile'=>7, 'counters'=>['marksman_all','mage_all'],        'countered_by'=>['butterfly','florentino']],
  ['id'=>'zuka',        'name'=>'Zuka',          'role'=>'Fighter',  'tier'=>'A', 'dmg'=>8,'tank'=>5,'cc'=>5,'sup'=>2,'mobile'=>8, 'counters'=>['tank_all','fighter_all'],         'countered_by'=>['grakk','ormarr']],
  ['id'=>'diaochan',    'name'=>'Diao Chan (Fighter)','role'=>'Fighter','tier'=>'B','dmg'=>7,'tank'=>4,'cc'=>6,'sup'=>3,'mobile'=>7,'counters'=>['assassin_all'],                  'countered_by'=>['tulen','ignis']],
  ['id'=>'riktor',      'name'=>'Riktor',        'role'=>'Fighter',  'tier'=>'B', 'dmg'=>7,'tank'=>6,'cc'=>5,'sup'=>2,'mobile'=>6, 'counters'=>['marksman_all'],                  'countered_by'=>['butterfly','murad']],
  ['id'=>'valhein_f',   'name'=>'Valhein (Fighter)','role'=>'Fighter','tier'=>'B','dmg'=>7,'tank'=>5,'cc'=>4,'sup'=>2,'mobile'=>7,'counters'=>['mage_all'],                       'countered_by'=>['kriknak','wiro']],
  // ASSASSIN
  ['id'=>'kriknak',     'name'=>'Kriknak',       'role'=>'Assassin', 'tier'=>'S', 'dmg'=>9,'tank'=>2,'cc'=>5,'sup'=>1,'mobile'=>9, 'counters'=>['mage_all','marksman_all','support_all'],'countered_by'=>['grakk','thane','chaugnar']],
  ['id'=>'wiro',        'name'=>'Wiro',          'role'=>'Assassin', 'tier'=>'S', 'dmg'=>10,'tank'=>2,'cc'=>3,'sup'=>1,'mobile'=>8,'counters'=>['mage_all','marksman_all'],       'countered_by'=>['thane','ormarr','natalya']],
  ['id'=>'raz',         'name'=>'Raz',           'role'=>'Assassin', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>8, 'counters'=>['mage_all','marksman_all'],       'countered_by'=>['thane','dirak','natalya']],
  ['id'=>'lindis',      'name'=>'Lindis',        'role'=>'Assassin', 'tier'=>'A', 'dmg'=>9,'tank'=>3,'cc'=>2,'sup'=>1,'mobile'=>8, 'counters'=>['tank_all','fighter_all'],        'countered_by'=>['natalya','annette']],
  ['id'=>'y0',          'name'=>'Y0',            'role'=>'Assassin', 'tier'=>'S', 'dmg'=>10,'tank'=>2,'cc'=>4,'sup'=>1,'mobile'=>9,'counters'=>['mage_all','marksman_all'],       'countered_by'=>['grakk','ormarr','thane']],
  ['id'=>'thithi',      'name'=>'Thithi',        'role'=>'Assassin', 'tier'=>'A', 'dmg'=>8,'tank'=>2,'cc'=>5,'sup'=>2,'mobile'=>9,'counters'=>['mage_all','marksman_all'],        'countered_by'=>['thane','chaugnar','natalya']],
  ['id'=>'nakroth',     'name'=>'Nakroth',       'role'=>'Assassin', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>4,'sup'=>1,'mobile'=>10,'counters'=>['mage_all','marksman_all'],       'countered_by'=>['grakk','ormarr']],
  ['id'=>'airi',        'name'=>'Airi',          'role'=>'Assassin', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>3,'sup'=>1,'mobile'=>9, 'counters'=>['mage_all','marksman_all'],       'countered_by'=>['thane','dirak']],
  ['id'=>'paine',       'name'=>'Paine',         'role'=>'Assassin', 'tier'=>'B', 'dmg'=>8,'tank'=>3,'cc'=>3,'sup'=>1,'mobile'=>8, 'counters'=>['mage_all'],                     'countered_by'=>['thane','natalya']],
  ['id'=>'hayate',      'name'=>'Hayate',        'role'=>'Assassin', 'tier'=>'B', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>10,'counters'=>['marksman_all'],                  'countered_by'=>['natalya','annette']],
  // MAGE
  ['id'=>'tulen',       'name'=>'Tulen',         'role'=>'Mage',     'tier'=>'S', 'dmg'=>10,'tank'=>2,'cc'=>3,'sup'=>2,'mobile'=>8,'counters'=>['tank_all','fighter_all'],        'countered_by'=>['butterfly','florentino','murad','kriknak']],
  ['id'=>'natalya',     'name'=>'Natalya',       'role'=>'Mage',     'tier'=>'S', 'dmg'=>9,'tank'=>2,'cc'=>7,'sup'=>3,'mobile'=>5,'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['butterfly','murad']],
  ['id'=>'ignis',       'name'=>'Ignis',         'role'=>'Mage',     'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>4,'sup'=>2,'mobile'=>5,'counters'=>['tank_all','fighter_all'],         'countered_by'=>['butterfly','florentino']],
  ['id'=>'ilumia',      'name'=>'Ilumia',        'role'=>'Mage',     'tier'=>'A', 'dmg'=>8,'tank'=>2,'cc'=>6,'sup'=>4,'mobile'=>5,'counters'=>['assassin_all'],                  'countered_by'=>['butterfly','murad']],
  ['id'=>'kahlii',      'name'=>'Kahlii',        'role'=>'Mage',     'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>4,'sup'=>3,'mobile'=>6,'counters'=>['tank_all'],                      'countered_by'=>['kriknak','nakroth']],
  ['id'=>'zata',        'name'=>'Zata',          'role'=>'Mage',     'tier'=>'S', 'dmg'=>9,'tank'=>2,'cc'=>5,'sup'=>3,'mobile'=>7,'counters'=>['fighter_all','tank_all'],         'countered_by'=>['butterfly','murad','y0']],
  ['id'=>'preyta',      'name'=>'Preyta',        'role'=>'Mage',     'tier'=>'B', 'dmg'=>8,'tank'=>3,'cc'=>5,'sup'=>4,'mobile'=>5,'counters'=>['tank_all'],                      'countered_by'=>['butterfly','florentino']],
  ['id'=>'lorion',      'name'=>'Lorion',        'role'=>'Mage',     'tier'=>'A', 'dmg'=>8,'tank'=>4,'cc'=>6,'sup'=>5,'mobile'=>5,'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['tulen','wiro']],
  ['id'=>'diemthien',   'name'=>'Diem Thien',    'role'=>'Mage',     'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>5,'sup'=>3,'mobile'=>6,'counters'=>['fighter_all'],                   'countered_by'=>['butterfly','kriknak']],
  ['id'=>'aleister',    'name'=>'Aleister',      'role'=>'Mage',     'tier'=>'B', 'dmg'=>8,'tank'=>2,'cc'=>5,'sup'=>3,'mobile'=>5,'counters'=>['marksman_all'],                  'countered_by'=>['butterfly','murad']],
  ['id'=>'eland',       'name'=>'Eland\'or',     'role'=>'Mage',     'tier'=>'B', 'dmg'=>8,'tank'=>2,'cc'=>4,'sup'=>3,'mobile'=>5,'counters'=>['tank_all'],                      'countered_by'=>['kriknak','wiro']],
  ['id'=>'diaochan_m',  'name'=>'Diao Chan',     'role'=>'Mage',     'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>7,'sup'=>3,'mobile'=>6,'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['butterfly','florentino']],
  ['id'=>'violet_m',    'name'=>'Violet (Mage)', 'role'=>'Mage',     'tier'=>'B', 'dmg'=>8,'tank'=>2,'cc'=>3,'sup'=>2,'mobile'=>6,'counters'=>['tank_all'],                      'countered_by'=>['butterfly','kriknak']],
  // MARKSMAN
  ['id'=>'yorn',        'name'=>'Yorn',          'role'=>'Marksman', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>5,'counters'=>['tank_all','fighter_all'],         'countered_by'=>['kriknak','y0','butterfly']],
  ['id'=>'violet',      'name'=>'Violet',        'role'=>'Marksman', 'tier'=>'S', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>7,'counters'=>['tank_all','fighter_all'],         'countered_by'=>['kriknak','nakroth']],
  ['id'=>'slimz',       'name'=>'Slimz',         'role'=>'Marksman', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>3,'sup'=>1,'mobile'=>8,'counters'=>['tank_all'],                      'countered_by'=>['y0','wiro']],
  ['id'=>'moren',       'name'=>'Moren',         'role'=>'Marksman', 'tier'=>'S', 'dmg'=>10,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>6,'counters'=>['tank_all','fighter_all'],        'countered_by'=>['butterfly','kriknak','y0']],
  ['id'=>'cresht',      'name'=>'Cresht',        'role'=>'Marksman', 'tier'=>'B', 'dmg'=>8,'tank'=>4,'cc'=>4,'sup'=>2,'mobile'=>5,'counters'=>['fighter_all'],                   'countered_by'=>['tulen','natalya']],
  ['id'=>'elsu',        'name'=>'Elsu',          'role'=>'Marksman', 'tier'=>'S', 'dmg'=>10,'tank'=>1,'cc'=>3,'sup'=>1,'mobile'=>5,'counters'=>['tank_all','fighter_all'],        'countered_by'=>['butterfly','murad','kriknak']],
  ['id'=>'astrid',      'name'=>'Astrid',        'role'=>'Marksman', 'tier'=>'B', 'dmg'=>8,'tank'=>3,'cc'=>3,'sup'=>2,'mobile'=>6,'counters'=>['tank_all'],                      'countered_by'=>['y0','nakroth']],
  ['id'=>'laville',     'name'=>'Laville',       'role'=>'Marksman', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>6,'counters'=>['tank_all','fighter_all'],         'countered_by'=>['kriknak','thithi']],
  ['id'=>'val',         'name'=>'Val',           'role'=>'Marksman', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>2,'sup'=>1,'mobile'=>6,'counters'=>['tank_all'],                      'countered_by'=>['butterfly','y0']],
  ['id'=>'yue',         'name'=>'Yue',           'role'=>'Marksman', 'tier'=>'A', 'dmg'=>9,'tank'=>2,'cc'=>3,'sup'=>1,'mobile'=>6,'counters'=>['tank_all','fighter_all'],         'countered_by'=>['kriknak','wiro']],
  // SUPPORT
  ['id'=>'annette',     'name'=>'Annette',       'role'=>'Support',  'tier'=>'S', 'dmg'=>3,'tank'=>3,'cc'=>8,'sup'=>9,'mobile'=>5,'counters'=>['fighter_all','assassin_all'],     'countered_by'=>['tulen','ignis']],
  ['id'=>'zip',         'name'=>'Zip',           'role'=>'Support',  'tier'=>'S', 'dmg'=>2,'tank'=>4,'cc'=>9,'sup'=>8,'mobile'=>5,'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['tulen','wiro']],
  ['id'=>'peura',       'name'=>'Peura',         'role'=>'Support',  'tier'=>'A', 'dmg'=>2,'tank'=>3,'cc'=>5,'sup'=>9,'mobile'=>6,'counters'=>['assassin_all'],                  'countered_by'=>['tulen','zata']],
  ['id'=>'helen',       'name'=>'Helen',         'role'=>'Support',  'tier'=>'A', 'dmg'=>3,'tank'=>3,'cc'=>7,'sup'=>9,'mobile'=>5,'counters'=>['fighter_all','assassin_all'],     'countered_by'=>['ignis','kriknak']],
  ['id'=>'teemee',      'name'=>'Teemee',        'role'=>'Support',  'tier'=>'A', 'dmg'=>2,'tank'=>4,'cc'=>6,'sup'=>9,'mobile'=>5,'counters'=>['assassin_all'],                  'countered_by'=>['tulen','y0']],
  ['id'=>'ata',         'name'=>'Ata',           'role'=>'Support',  'tier'=>'B', 'dmg'=>3,'tank'=>4,'cc'=>5,'sup'=>8,'mobile'=>6,'counters'=>['fighter_all'],                   'countered_by'=>['tulen','natalya']],
  ['id'=>'krizzix',     'name'=>'Krizzix',       'role'=>'Support',  'tier'=>'S', 'dmg'=>3,'tank'=>5,'cc'=>8,'sup'=>9,'mobile'=>6,'counters'=>['assassin_all','fighter_all'],     'countered_by'=>['tulen','zata']],
  ['id'=>'lumburr',     'name'=>'Lumburr',       'role'=>'Support',  'tier'=>'A', 'dmg'=>4,'tank'=>5,'cc'=>7,'sup'=>8,'mobile'=>4,'counters'=>['assassin_all'],                  'countered_by'=>['tulen','ignis']],
  ['id'=>'mganga',      'name'=>'Mganga',        'role'=>'Support',  'tier'=>'B', 'dmg'=>5,'tank'=>3,'cc'=>5,'sup'=>7,'mobile'=>5,'counters'=>['fighter_all'],                   'countered_by'=>['butterfly','florentino']],
];

// Build indexed map
$HERO_MAP = [];
foreach ($HEROES as $h) { $HERO_MAP[$h['id']] = $h; }

// ── Draft Order (6 ban, 10 pick) ────────────────────────────
$DRAFT_ORDER = [
  ['team'=>'blue','type'=>'ban', 'idx'=>0],
  ['team'=>'red', 'type'=>'ban', 'idx'=>0],
  ['team'=>'blue','type'=>'ban', 'idx'=>1],
  ['team'=>'red', 'type'=>'ban', 'idx'=>1],
  ['team'=>'blue','type'=>'ban', 'idx'=>2],
  ['team'=>'red', 'type'=>'ban', 'idx'=>2],
  ['team'=>'blue','type'=>'pick','idx'=>0],
  ['team'=>'red', 'type'=>'pick','idx'=>0],
  ['team'=>'red', 'type'=>'pick','idx'=>1],
  ['team'=>'blue','type'=>'pick','idx'=>1],
  ['team'=>'blue','type'=>'pick','idx'=>2],
  ['team'=>'red', 'type'=>'pick','idx'=>2],
  ['team'=>'red', 'type'=>'pick','idx'=>3],
  ['team'=>'blue','type'=>'pick','idx'=>3],
  ['team'=>'blue','type'=>'pick','idx'=>4],
  ['team'=>'red', 'type'=>'pick','idx'=>4],
];

// ── Session Init ─────────────────────────────────────────────
if (!isset($_SESSION['draft'])) { resetDraft(); }

function resetDraft() {
  $_SESSION['draft'] = [
    'blue_picks' => array_fill(0,5,null),
    'red_picks'  => array_fill(0,5,null),
    'blue_bans'  => array_fill(0,3,null),
    'red_bans'   => array_fill(0,3,null),
    'phase'      => 0,
    'done'       => false,
  ];
}

// ── Actions ──────────────────────────────────────────────────
$action = $_POST['action'] ?? '';
$draft  = &$_SESSION['draft'];

if ($action === 'reset') { resetDraft(); header('Location: '.$_SERVER['PHP_SELF']); exit; }

if ($action === 'confirm' && !$draft['done']) {
  $hero_id = $_POST['hero_id'] ?? '';
  global $DRAFT_ORDER, $HERO_MAP;
  $used = array_merge(
    array_filter($draft['blue_picks']), array_filter($draft['red_picks']),
    array_filter($draft['blue_bans']),  array_filter($draft['red_bans'])
  );
  if ($hero_id && isset($HERO_MAP[$hero_id]) && !in_array($hero_id, $used)) {
    $step = $DRAFT_ORDER[$draft['phase']];
    if ($step['type'] === 'ban') {
      $draft[$step['team'].'_bans'][$step['idx']] = $hero_id;
    } else {
      $draft[$step['team'].'_picks'][$step['idx']] = $hero_id;
    }
    $draft['phase']++;
    if ($draft['phase'] >= count($DRAFT_ORDER)) $draft['done'] = true;
  }
  header('Location: '.$_SERVER['PHP_SELF']); exit;
}

if ($action === 'undo' && $draft['phase'] > 0) {
  $draft['phase']--;
  $draft['done'] = false;
  $step = $DRAFT_ORDER[$draft['phase']];
  if ($step['type'] === 'ban') { $draft[$step['team'].'_bans'][$step['idx']] = null; }
  else { $draft[$step['team'].'_picks'][$step['idx']] = null; }
  header('Location: '.$_SERVER['PHP_SELF']); exit;
}

// ── Helpers ───────────────────────────────────────────────────
function getHero($id) {
  global $HERO_MAP;
  return $id ? ($HERO_MAP[$id] ?? null) : null;
}

function usedIds() {
  global $draft;
  return array_filter(array_merge(
    $draft['blue_picks'], $draft['red_picks'],
    $draft['blue_bans'],  $draft['red_bans']
  ));
}

function teamStats($picks) {
  $heroes = array_filter(array_map('getHero', $picks));
  if (!$heroes) return ['dmg'=>0,'tank'=>0,'cc'=>0,'sup'=>0,'mobile'=>0];
  $n = count($heroes);
  $s = ['dmg'=>0,'tank'=>0,'cc'=>0,'sup'=>0,'mobile'=>0];
  foreach ($heroes as $h) { foreach ($s as $k=>$v) $s[$k]+=$h[$k]; }
  foreach ($s as $k=>$v) $s[$k] = round($v/$n,1);
  return $s;
}

function teamScore($picks) {
  $s = teamStats($picks);
  return round(($s['dmg']*2+$s['tank']+$s['cc']+$s['sup']+$s['mobile'])/6,1);
}

function analyzeTeam($picks) {
  $heroes = array_filter(array_map('getHero', $picks));
  $roles  = array_map(fn($h)=>$h['role'], $heroes);
  $rc = array_count_values($roles);
  $warn = []; $tips = [];
  if (empty($rc['Tank'])) $warn[] = '⚠️ ขาด Tank';
  if (empty($rc['Support'])) $tips[] = '💡 ควรมี Support';
  if (empty($rc['Marksman']) && empty($rc['Fighter'])) $tips[] = '💡 ควรมี Marksman หรือ Fighter';
  if (($rc['Assassin']??0)>=2) $tips[] = '💡 Assassin เยอะ อาจขาด sustain';
  $s = teamStats($picks);
  if ($s['cc']<5) $warn[] = '⚠️ CC น้อยเกินไป';
  if ($s['dmg']<5) $warn[] = '⚠️ ดาเมจรวมต่ำ';
  return compact('warn','tips');
}

function getCounterSuggestions($enemyPicks, $myPicks, $limit=5) {
  global $HEROES;
  $used = usedIds();
  $enemyHeroes = array_filter(array_map('getHero', $enemyPicks));
  $myHeroes    = array_filter(array_map('getHero', $myPicks));
  $myRoles = array_map(fn($h)=>$h['role'], $myHeroes);
  $enemyRoles = array_map(fn($h)=>$h['role'], $enemyHeroes);
  $erc = array_count_values($enemyRoles);
  $mrc = array_count_values($myRoles);
  $myStats = teamStats($myPicks);

  $scored = [];
  foreach ($HEROES as $h) {
    if (in_array($h['id'], $used)) continue;
    $score = 0; $reasons = [];

    // +3 ถ้าขาด Tank
    if (empty($mrc['Tank']) && $h['role']==='Tank') { $score+=3; $reasons[]='เติม Tank ที่ขาด'; }
    // +2 ถ้าขาด Support
    if (empty($mrc['Support']) && $h['role']==='Support' && $h['sup']>=8) { $score+=2; $reasons[]='เติม Support'; }
    // +2 ถ้า CC ต่ำ
    if ($myStats['cc']<5 && $h['cc']>=8) { $score+=2; $reasons[]='เพิ่ม CC ให้ทีม'; }
    // +2 ถ้าศัตรูมี Assassin เยอะ
    if (($erc['Assassin']??0)>=2 && $h['tank']>=7) { $score+=2; $reasons[]='Counter Assassin'; }
    // +2 ถ้าศัตรูมี Mage เยอะ
    if (($erc['Mage']??0)>=2 && $h['mobile']>=8) { $score+=2; $reasons[]='เคลื่อนที่หนี Mage'; }
    // +3 direct counter
    foreach ($enemyHeroes as $e) {
      if (in_array($e['id'], $h['counters']??[])) { $score+=3; $reasons[]='counter '.$e['name']; }
    }
    // -1 ถ้าศัตรูมีตัว counter ตัวนี้
    foreach ($enemyHeroes as $e) {
      if (in_array($h['id'], $e['counters']??[])) $score-=1;
    }
    // ขาด Marksman
    if (empty($mrc['Marksman']) && $h['role']==='Marksman' && $h['dmg']>=9) { $score+=2; $reasons[]='เติม Marksman'; }

    if ($score>0) $scored[] = ['hero'=>$h,'score'=>$score,'reasons'=>array_unique($reasons)];
  }
  usort($scored, fn($a,$b)=>$b['score']-$a['score']);
  return array_slice($scored,0,$limit);
}

function getBanSuggestions($myPicks, $limit=3) {
  global $HEROES;
  $used = usedIds();
  $myHeroes = array_filter(array_map('getHero', $myPicks));
  $myRoles = array_map(fn($h)=>$h['role'], $myHeroes);
  $mrc = array_count_values($myRoles);

  $scored = [];
  foreach ($HEROES as $h) {
    if (in_array($h['id'], $used)) continue;
    $score = 0; $reasons = [];
    // Ban tier S ที่ counter ทีมเรา
    if ($h['tier']==='S') { $score+=2; $reasons[]='Tier S ตัวโหด'; }
    foreach ($myHeroes as $me) {
      if (in_array($me['id'], $h['counters']??[])) { $score+=3; $reasons[]='counter '.$me['name'].' ของเรา'; }
    }
    if ($score>0) $scored[] = ['hero'=>$h,'score'=>$score,'reasons'=>array_unique($reasons)];
  }
  usort($scored, fn($a,$b)=>$b['score']-$a['score']);
  return array_slice($scored,0,$limit);
}

function tierColor($tier) {
  return match($tier) {
    'S'=>'#c0392b','A'=>'#e67e22','B'=>'#27ae60','C'=>'#2980b9',default=>'#7f8c8d'
  };
}
function roleColor($role) {
  return match($role) {
    'Tank'=>'#2980b9','Fighter'=>'#e67e22','Assassin'=>'#7f8c8d',
    'Mage'=>'#8e44ad','Marksman'=>'#f39c12','Support'=>'#27ae60',default=>'#95a5a6'
  };
}
function statBar($val,$color) {
  $w = $val*10;
  return "<div class='bar-wrap'><div class='bar-fill' style='width:{$w}%;background:{$color}'></div><span class='bar-num'>{$val}</span></div>";
}

// ── Filter state ──────────────────────────────────────────────
$filterRole = $_GET['role'] ?? 'all';
$filterTier = $_GET['tier'] ?? 'all';
$search     = strtolower(trim($_GET['q'] ?? ''));
$viewMode   = $_GET['view'] ?? 'draft'; // draft | tier

$d = $draft;
$step = (!$d['done'] && $d['phase'] < count($DRAFT_ORDER)) ? $DRAFT_ORDER[$d['phase']] : null;
$usedIds = usedIds();

$heroesFiltered = array_filter($HEROES, function($h) use ($filterRole,$filterTier,$search,$usedIds) {
  if ($filterRole!=='all' && $h['role']!==$filterRole) return false;
  if ($filterTier!=='all' && $h['tier']!==$filterTier) return false;
  if ($search && strpos(strtolower($h['name']),$search)===false) return false;
  return true;
});

$counterSugg = getCounterSuggestions($d['red_picks'], $d['blue_picks']);
$banSugg     = getBanSuggestions($d['blue_picks']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ROV Draft Tool</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#0f1923;color:#e0e6ed;min-height:100vh}
a{color:inherit;text-decoration:none}

/* ── Layout ── */
.header{background:#1a2533;border-bottom:2px solid #e2b44b;padding:12px 20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.header h1{font-size:20px;font-weight:700;color:#e2b44b;letter-spacing:1px}
.header .sub{font-size:12px;color:#7f9ab5}
.tabs{display:flex;gap:4px;margin-left:auto}
.tab{padding:6px 14px;border-radius:4px;font-size:12px;cursor:pointer;border:1px solid #2c3e50;background:transparent;color:#7f9ab5;transition:.15s}
.tab.active,.tab:hover{background:#2c3e50;color:#e0e6ed}

.layout{display:grid;grid-template-columns:1fr 280px;gap:0;min-height:calc(100vh - 55px)}
.left-panel{padding:14px;display:flex;flex-direction:column;gap:12px;border-right:1px solid #1e2d3d}
.right-panel{padding:14px;display:flex;flex-direction:column;gap:12px;overflow-y:auto}

/* ── Controls ── */
.controls{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.search-inp{background:#1a2533;border:1px solid #2c3e50;border-radius:4px;color:#e0e6ed;padding:6px 10px;font-size:13px;flex:1;min-width:120px}
.search-inp:focus{outline:none;border-color:#e2b44b}
.filter-btn{padding:4px 10px;border-radius:12px;font-size:11px;cursor:pointer;border:1px solid #2c3e50;background:transparent;color:#7f9ab5;transition:.15s}
.filter-btn:hover,.filter-btn.active{border-color:#e2b44b;color:#e2b44b;background:#1a2533}

/* ── Hero Grid ── */
.hero-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(72px,1fr));gap:7px;max-height:420px;overflow-y:auto;padding-right:2px}
.hero-card{border:1px solid #2c3e50;border-radius:6px;padding:8px 4px 6px;text-align:center;cursor:pointer;background:#1a2533;transition:.15s;position:relative;user-select:none}
.hero-card:hover:not(.used){border-color:#e2b44b;background:#223344}
.hero-card.selected{border:2px solid #e2b44b;background:#2a3a1a}
.hero-card.used{opacity:.25;cursor:default;pointer-events:none}
.hero-card .hname{font-size:9px;color:#7f9ab5;margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.hero-card .hrole{font-size:8px;padding:1px 4px;border-radius:3px;margin-top:3px;display:inline-block;color:#fff;font-weight:600}
.hero-card .htier{position:absolute;top:3px;right:3px;font-size:8px;font-weight:700}
.hero-emoji{font-size:22px;line-height:1}

/* ── Draft Board ── */
.board{background:#1a2533;border:1px solid #2c3e50;border-radius:8px;padding:12px;display:flex;flex-direction:column;gap:10px}
.team-row{display:flex;flex-direction:column;gap:5px}
.team-label{font-size:11px;font-weight:600;letter-spacing:.05em;text-transform:uppercase}
.team-blue{color:#4a9eff}
.team-red {color:#ff6b6b}
.pick-slots{display:flex;gap:5px;flex-wrap:wrap}
.slot{width:46px;height:50px;border:1px dashed #2c3e50;border-radius:5px;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0f1923;transition:.15s;position:relative}
.slot.active-slot{border:1.5px solid #e2b44b;box-shadow:0 0 6px #e2b44b44}
.slot.filled{border-style:solid;background:#1a2533}
.slot .sname{font-size:7px;color:#7f9ab5;text-align:center;max-width:44px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:1px}
.ban-slots{display:flex;gap:4px;align-items:center}
.ban-slot{width:34px;height:34px;border:1px dashed #4a3030;border-radius:4px;display:flex;align-items:center;justify-content:center;background:#150f0f;font-size:13px;transition:.15s}
.ban-slot.active-slot{border:1.5px solid #ff6b6b;box-shadow:0 0 5px #ff6b6b44}
.ban-slot.filled{border-style:solid;background:#2a1515}
.ban-slot.filled span{opacity:.7}
.ban-label{font-size:9px;color:#4a3030;margin-left:4px}
.divider{border:none;border-top:1px solid #1e2d3d}

/* ── Phase ── */
.phase-tag{font-size:11px;padding:3px 10px;border-radius:10px;font-weight:600}
.ph-ban{background:#2a1515;color:#ff6b6b}
.ph-pick{background:#1a2a1a;color:#4aff9e}
.ph-done{background:#1a2533;color:#e2b44b}

/* ── Action Buttons ── */
.action-row{display:flex;gap:7px;flex-wrap:wrap;margin-top:4px}
.btn{padding:7px 14px;border-radius:4px;font-size:12px;cursor:pointer;border:1px solid #2c3e50;background:#1a2533;color:#e0e6ed;transition:.15s;display:flex;align-items:center;gap:5px}
.btn:hover{background:#2c3e50}
.btn:active{transform:scale(.97)}
.btn-confirm{border-color:#4aff9e;color:#4aff9e}
.btn-confirm:hover{background:#1a2a1a}
.btn-undo{border-color:#f39c12;color:#f39c12}
.btn-undo:hover{background:#2a1f0a}
.btn-reset{border-color:#ff6b6b;color:#ff6b6b}
.btn-reset:hover{background:#2a1515}

/* ── Analysis Panel ── */
.panel{background:#1a2533;border:1px solid #2c3e50;border-radius:8px;padding:12px;display:flex;flex-direction:column;gap:9px}
.panel-title{font-size:13px;font-weight:600;color:#e2b44b;display:flex;align-items:center;gap:6px}
.score-row{display:flex;gap:8px}
.score-card{flex:1;background:#0f1923;border-radius:5px;padding:8px;text-align:center}
.score-num{font-size:22px;font-weight:700}
.score-lbl{font-size:10px;color:#7f9ab5}
.good{color:#4aff9e}.warn{color:#f39c12}.bad{color:#ff6b6b}

.bar-wrap{display:flex;align-items:center;gap:4px;height:14px}
.bar-fill{height:6px;border-radius:3px;min-width:2px;transition:width .3s}
.bar-num{font-size:10px;color:#7f9ab5;min-width:24px;text-align:right}
.stat-label{font-size:10px;color:#7f9ab5;min-width:32px}
.stat-row{display:flex;align-items:center;gap:4px;font-size:10px}

.warn-item{font-size:11px;line-height:1.6}
.warn-item.w{color:#ff6b6b}
.warn-item.t{color:#f39c12}
.warn-item.ok{color:#4aff9e}

/* ── Counter Suggest ── */
.sugg-title{font-size:11px;font-weight:600;color:#e0e6ed;margin-bottom:2px}
.sugg-card{background:#0f1923;border:1px solid #2c3e50;border-radius:5px;padding:7px 8px;display:flex;align-items:center;gap:7px;margin-bottom:5px;cursor:pointer;transition:.15s}
.sugg-card:hover{border-color:#e2b44b;background:#1a2533}
.sugg-info{flex:1;min-width:0}
.sugg-name{font-size:12px;font-weight:600;color:#e0e6ed}
.sugg-reason{font-size:10px;color:#7f9ab5;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sugg-score{font-size:13px;font-weight:700;color:#e2b44b;min-width:20px;text-align:right}

/* ── Tier View ── */
.tier-section{margin-bottom:14px}
.tier-header{font-size:13px;font-weight:700;padding:4px 10px;border-radius:4px;margin-bottom:8px;display:inline-block}
.tier-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(68px,1fr));gap:6px}

/* ── Tooltip ── */
.tooltip{position:relative}
.tooltip .tip{display:none;position:absolute;bottom:100%;left:50%;transform:translateX(-50%);background:#0f1923;border:1px solid #e2b44b;border-radius:4px;padding:5px 8px;font-size:10px;white-space:nowrap;z-index:100;color:#e0e6ed;pointer-events:none;margin-bottom:4px}
.tooltip:hover .tip{display:block}

/* ── Phase notice ── */
.phase-notice{background:#1a2533;border:1px solid #e2b44b33;border-radius:6px;padding:10px 12px;font-size:12px;color:#7f9ab5;line-height:1.7}
.phase-notice strong{color:#e2b44b}

@media(max-width:700px){
  .layout{grid-template-columns:1fr}
  .right-panel{border-top:1px solid #1e2d3d}
}
</style>
</head>
<body>

<div class="header">
  <div>
    <h1>⚔️ ROV Draft Tool</h1>
    <div class="sub">Arena of Valor — ระบบดราฟพร้อมวิเคราะห์และดราฟแก้ตาม Phase</div>
  </div>
  <div class="tabs">
    <a href="?view=draft<?= $search?'&q='.urlencode($search):'' ?>" class="tab <?= $viewMode==='draft'?'active':'' ?>">🎯 Draft</a>
    <a href="?view=tier<?= $search?'&q='.urlencode($search):'' ?>" class="tab <?= $viewMode==='tier'?'active':'' ?>">📊 Tier List</a>
  </div>
</div>

<div class="layout">

<!-- ════ LEFT PANEL ════ -->
<div class="left-panel">

  <!-- Controls -->
  <form method="GET" action="" style="display:contents">
    <input type="hidden" name="view" value="<?= htmlspecialchars($viewMode) ?>">
    <div class="controls">
      <input class="search-inp" type="text" name="q" placeholder="🔍 ค้นหาฮีโร่..." value="<?= htmlspecialchars($search) ?>" oninput="this.form.submit()">
      <?php foreach(['all','Tank','Fighter','Assassin','Mage','Marksman','Support'] as $r): ?>
        <button type="submit" name="role" value="<?= $r ?>" class="filter-btn <?= $filterRole===$r?'active':'' ?>"><?= $r==='all'?'ทั้งหมด':$r ?></button>
      <?php endforeach; ?>
      <?php foreach(['all','S','A','B'] as $t): ?>
        <button type="submit" name="tier" value="<?= $t ?>" class="filter-btn <?= $filterTier===$t?'active':'' ?>"><?= $t==='all'?'Tier:All':'T-'.$t ?></button>
      <?php endforeach; ?>
    </div>
  </form>

  <?php if ($viewMode === 'draft'): ?>

  <!-- Phase instruction box -->
  <?php if ($step): ?>
  <div class="phase-notice">
    <?php
      $team_th  = $step['team']==='blue' ? '🔵 <strong>ทีมน้ำเงิน</strong>' : '🔴 <strong>ทีมแดง</strong>';
      $type_th  = $step['type']==='ban'  ? '<strong style="color:#ff6b6b">แบน</strong>' : '<strong style="color:#4aff9e">เลือกตัว</strong>';
      $phase_no = $d['phase']+1;
      echo "เฟส {$phase_no}/16 — {$team_th} {$type_th}<br>";
      // Show contextual hint
      if ($step['type']==='ban') {
        $sugg3 = array_slice($banSugg,0,3);
        if ($sugg3) {
          $names = implode(', ', array_map(fn($s)=>'<strong>'.$s['hero']['name'].'</strong>', $sugg3));
          echo "💡 แนะนำแบน: {$names}";
        }
      } else {
        $enemy = $step['team']==='blue' ? $d['red_picks'] : $d['blue_picks'];
        $my    = $step['team']==='blue' ? $d['blue_picks'] : $d['red_picks'];
        $cs    = getCounterSuggestions($enemy, $my, 3);
        if ($cs) {
          $names = implode(', ', array_map(fn($s)=>'<strong>'.$s['hero']['name'].'</strong>', $cs));
          echo "💡 แนะนำ pick: {$names}";
        } else {
          echo "เลือกฮีโร่แล้วกด <strong>ยืนยัน</strong>";
        }
      }
    ?>
  </div>
  <?php elseif ($d['done']): ?>
  <div class="phase-notice">✅ <strong>ดราฟเสร็จสิ้น!</strong> ดูการวิเคราะห์ทีมทางขวา</div>
  <?php endif; ?>

  <!-- Hero Grid -->
  <form method="POST" id="heroForm">
    <input type="hidden" name="action" value="confirm">
    <input type="hidden" name="hero_id" id="heroId" value="">
    <div class="hero-grid">
      <?php foreach ($heroesFiltered as $h):
        $isUsed = in_array($h['id'], $usedIds);
        $isSel  = ($_POST['hero_id']??'')===$h['id'];
        $cls    = 'hero-card'.($isUsed?' used':'').($isSel?' selected':'');
        $rc     = roleColor($h['role']);
        $tc     = tierColor($h['tier']);
      ?>
      <div class="<?= $cls ?> tooltip" onclick="selectHero('<?= $h['id'] ?>')">
        <div class="htier" style="color:<?= $tc ?>"><?= $h['tier'] ?></div>
        <div class="hero-emoji"><?= heroEmoji($h['role']) ?></div>
        <div class="hname"><?= htmlspecialchars($h['name']) ?></div>
        <div class="hrole" style="background:<?= $rc ?>"><?= $h['role'] ?></div>
        <div class="tip"><?= htmlspecialchars($h['name']) ?> | DMG:<?= $h['dmg'] ?> Tank:<?= $h['tank'] ?> CC:<?= $h['cc'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </form>

  <!-- Action buttons -->
  <div class="action-row">
    <?php if ($step && isset($_POST['hero_id'])===false): // show if hero selected via JS ?>
    <?php endif; ?>
    <button class="btn btn-confirm" onclick="submitConfirm()" id="confirmBtn" style="display:none">✅ ยืนยัน (<span id="confirmName">-</span>)</button>
    <?php if ($d['phase']>0): ?>
      <form method="POST" style="display:inline"><input type="hidden" name="action" value="undo"><button class="btn btn-undo" type="submit">↩ ย้อน</button></form>
    <?php endif; ?>
    <form method="POST" style="display:inline"><input type="hidden" name="action" value="reset"><button class="btn btn-reset" type="submit" onclick="return confirm('รีเซ็ตการดราฟทั้งหมด?')">🔄 รีเซ็ต</button></form>
  </div>

  <?php else: // Tier View ?>

  <?php
  $tierGroups = ['S'=>[],'A'=>[],'B'=>[]];
  foreach ($heroesFiltered as $h) {
    if (isset($tierGroups[$h['tier']])) $tierGroups[$h['tier']][] = $h;
  }
  ?>
  <?php foreach ($tierGroups as $tier => $heroes): if (!$heroes) continue; ?>
  <div class="tier-section">
    <div class="tier-header" style="background:<?= tierColor($tier) ?>22;color:<?= tierColor($tier) ?>;border:1px solid <?= tierColor($tier) ?>44">
      Tier <?= $tier ?> — <?= count($heroes) ?> ตัว
    </div>
    <div class="tier-grid">
      <?php foreach ($heroes as $h):
        $rc = roleColor($h['role']);
      ?>
      <div class="hero-card tooltip">
        <div class="htier" style="color:<?= tierColor($h['tier']) ?>"><?= $h['tier'] ?></div>
        <div class="hero-emoji"><?= heroEmoji($h['role']) ?></div>
        <div class="hname"><?= htmlspecialchars($h['name']) ?></div>
        <div class="hrole" style="background:<?= $rc ?>"><?= $h['role'] ?></div>
        <div class="tip">
          DMG:<?= $h['dmg'] ?> | Tank:<?= $h['tank'] ?> | CC:<?= $h['cc'] ?> | Sup:<?= $h['sup'] ?> | Mob:<?= $h['mobile'] ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <?php endif; ?>
</div><!-- /left-panel -->

<!-- ════ RIGHT PANEL ════ -->
<div class="right-panel">

  <!-- Draft Board -->
  <div class="board">
    <?php
    $curStep = $step;
    $makeSlot = function($team,$type,$idx) use ($d,$curStep,$HERO_MAP) {
      $arr  = $d[$team.'_'.($type==='ban'?'bans':'picks')];
      $hid  = $arr[$idx] ?? null;
      $h    = $hid ? ($HERO_MAP[$hid]??null) : null;
      $isA  = $curStep && $curStep['team']===$team && $curStep['type']===$type && $curStep['idx']===$idx;
      if ($type==='ban') {
        $cls = 'ban-slot'.($h?' filled':'').($isA?' active-slot':'');
        $inner = $h ? '<span>'.heroEmoji($h['role']).'</span>' : '';
        echo "<div class='{$cls}'>{$inner}</div>";
      } else {
        $cls = 'slot'.($h?' filled':'').($isA?' active-slot':'');
        $inner = $h ? '<span style="font-size:18px">'.heroEmoji($h['role']).'</span><span class="sname">'.htmlspecialchars($h['name']).'</span>' : '';
        echo "<div class='{$cls}'>{$inner}</div>";
      }
    };
    $phTag = $step ? ($step['type']==='ban'
      ? '<span class="phase-tag ph-ban">แบน</span>'
      : '<span class="phase-tag ph-pick">เลือก</span>')
      : '<span class="phase-tag ph-done">✅ เสร็จ</span>';
    echo "<div style='display:flex;gap:8px;align-items:center;flex-wrap:wrap'>{$phTag}<span style='font-size:11px;color:#7f9ab5'>เฟส {$d['phase']}/16</span></div>";
    ?>

    <div class="team-row">
      <div class="team-label team-blue">🔵 ทีมน้ำเงิน</div>
      <div class="ban-slots">
        <?php for($i=0;$i<3;$i++) $makeSlot('blue','ban',$i); ?>
        <span class="ban-label">BAN</span>
      </div>
      <div class="pick-slots">
        <?php for($i=0;$i<5;$i++) $makeSlot('blue','pick',$i); ?>
      </div>
    </div>

    <hr class="divider">

    <div class="team-row">
      <div class="team-label team-red">🔴 ทีมแดง</div>
      <div class="ban-slots">
        <?php for($i=0;$i<3;$i++) $makeSlot('red','ban',$i); ?>
        <span class="ban-label">BAN</span>
      </div>
      <div class="pick-slots">
        <?php for($i=0;$i<5;$i++) $makeSlot('red','pick',$i); ?>
      </div>
    </div>
  </div>

  <!-- Analysis -->
  <?php
  $bScore = teamScore($d['blue_picks']);
  $rScore = teamScore($d['red_picks']);
  $bAna   = analyzeTeam($d['blue_picks']);
  $rAna   = analyzeTeam($d['red_picks']);
  $bStats = teamStats($d['blue_picks']);
  $hasPicks = array_filter($d['blue_picks']) || array_filter($d['red_picks']);
  ?>
  <div class="panel">
    <div class="panel-title">📊 วิเคราะห์ทีม</div>
    <?php if (!$hasPicks): ?>
      <div style="font-size:12px;color:#7f9ab5">เริ่มดราฟเพื่อดูการวิเคราะห์</div>
    <?php else: ?>
    <div class="score-row">
      <div class="score-card">
        <div class="score-lbl">คะแนน 🔵</div>
        <div class="score-num <?= $bScore>=7?'good':($bScore>=4?'warn':'bad') ?>"><?= $bScore ?></div>
      </div>
      <div class="score-card">
        <div class="score-lbl">คะแนน 🔴</div>
        <div class="score-num <?= $rScore>=7?'good':($rScore>=4?'warn':'bad') ?>"><?= $rScore ?></div>
      </div>
    </div>
    <div style="font-size:10px;color:#7f9ab5;margin-bottom:2px">สถิติ 🔵 ทีมน้ำเงิน</div>
    <?php
    $bars=[['DMG',$bStats['dmg'],'#e24b4a'],['Tank',$bStats['tank'],'#4a9eff'],['CC',$bStats['cc'],'#7f77dd'],['Sup',$bStats['sup'],'#27ae60'],['Mob',$bStats['mobile'],'#f39c12']];
    foreach($bars as [$lbl,$val,$col]): ?>
    <div class="stat-row"><span class="stat-label"><?= $lbl ?></span><?= statBar($val,$col) ?></div>
    <?php endforeach; ?>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <div style="flex:1;min-width:100px">
        <div style="font-size:10px;color:#4a9eff;font-weight:600;margin-bottom:3px">🔵 น้ำเงิน</div>
        <?php
        foreach($bAna['warn'] as $w) echo "<div class='warn-item w'>{$w}</div>";
        foreach($bAna['tips'] as $t) echo "<div class='warn-item t'>{$t}</div>";
        if (!$bAna['warn'] && !$bAna['tips']) echo "<div class='warn-item ok'>✅ ทีมสมดุล</div>";
        ?>
      </div>
      <div style="flex:1;min-width:100px">
        <div style="font-size:10px;color:#ff6b6b;font-weight:600;margin-bottom:3px">🔴 แดง</div>
        <?php
        foreach($rAna['warn'] as $w) echo "<div class='warn-item w'>{$w}</div>";
        foreach($rAna['tips'] as $t) echo "<div class='warn-item t'>{$t}</div>";
        if (!$rAna['warn'] && !$rAna['tips']) echo "<div class='warn-item ok'>✅ ทีมสมดุล</div>";
        ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Counter Suggestions -->
  <div class="panel">
    <div class="panel-title">🔄 ดราฟแก้ (Counter Pick)</div>
    <div class="sugg-title" style="color:#4aff9e">แนะนำ Pick สำหรับ 🔵 ทีมน้ำเงิน</div>
    <?php if (!$counterSugg): ?>
      <div style="font-size:11px;color:#7f9ab5">เลือกตัวในทีมเพื่อรับคำแนะนำ counter</div>
    <?php else: foreach ($counterSugg as $sg):
      $h = $sg['hero']; $rc = roleColor($h['role']); ?>
      <div class="sugg-card" onclick="selectHero('<?= $h['id'] ?>')">
        <span style="font-size:18px"><?= heroEmoji($h['role']) ?></span>
        <div class="sugg-info">
          <div class="sugg-name"><?= htmlspecialchars($h['name']) ?>
            <span style="background:<?= $rc ?>;color:#fff;font-size:8px;padding:1px 4px;border-radius:3px;margin-left:3px"><?= $h['role'] ?></span>
            <span style="color:<?= tierColor($h['tier']) ?>;font-size:9px;font-weight:700;margin-left:3px"><?= $h['tier'] ?></span>
          </div>
          <div class="sugg-reason"><?= htmlspecialchars(implode(' · ', $sg['reasons'])) ?></div>
        </div>
        <div class="sugg-score"><?= $sg['score'] ?></div>
      </div>
    <?php endforeach; endif; ?>

    <div class="sugg-title" style="color:#ff6b6b;margin-top:6px">แนะนำ Ban (Priority Ban)</div>
    <?php if (!$banSugg): ?>
      <div style="font-size:11px;color:#7f9ab5">เลือกตัวในทีมเพื่อรับคำแนะนำ ban</div>
    <?php else: foreach ($banSugg as $sg):
      $h = $sg['hero']; $rc = roleColor($h['role']); ?>
      <div class="sugg-card">
        <span style="font-size:18px"><?= heroEmoji($h['role']) ?></span>
        <div class="sugg-info">
          <div class="sugg-name"><?= htmlspecialchars($h['name']) ?>
            <span style="background:<?= $rc ?>;color:#fff;font-size:8px;padding:1px 4px;border-radius:3px;margin-left:3px"><?= $h['role'] ?></span>
            <span style="color:<?= tierColor($h['tier']) ?>;font-size:9px;font-weight:700;margin-left:3px"><?= $h['tier'] ?></span>
          </div>
          <div class="sugg-reason"><?= htmlspecialchars(implode(' · ', $sg['reasons'])) ?></div>
        </div>
        <div class="sugg-score"><?= $sg['score'] ?></div>
      </div>
    <?php endforeach; endif; ?>
  </div>

</div><!-- /right-panel -->
</div><!-- /layout -->

<script>
let selectedId = '';

function heroEmoji(role) { /* handled server-side */ }

function selectHero(id) {
  selectedId = id;
  document.querySelectorAll('.hero-card').forEach(el => {
    el.classList.remove('selected');
    if (el.getAttribute('onclick') && el.getAttribute('onclick').includes("'"+id+"'")) {
      el.classList.add('selected');
    }
  });
  document.getElementById('heroId').value = id;
  // find name
  const card = document.querySelector('.hero-card.selected .hname');
  if (card) {
    document.getElementById('confirmName').textContent = card.textContent;
    document.getElementById('confirmBtn').style.display = 'flex';
  }
}

function submitConfirm() {
  if (!selectedId) return;
  document.getElementById('heroId').value = selectedId;
  document.getElementById('heroForm').submit();
}
</script>

<?php
// ── Helper: emoji by role ────────────────────────────────────
function heroEmoji($role) {
  return match($role) {
    'Tank'=>'🛡️','Fighter'=>'⚔️','Assassin'=>'🗡️',
    'Mage'=>'🔮','Marksman'=>'🏹','Support'=>'💚',
    default=>'❓'
  };
}
?>
</body>
</html>
