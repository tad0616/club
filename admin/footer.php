<?php
/**
 * Club module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Club
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

echo '<div class="text-center"><a href="https://xoops.org" target="_blank" rel="noopener noreferrer"><img src="../images/admin/xoopsmicrobutton.gif" alt="XOOPS（另開新視窗）" title="XOOPS（另開新視窗）"></a></div>';
echo "<div class='text-center small fst-italic p-1'><strong>" . htmlspecialchars((string) $xoopsModule->getVar('name'), ENT_QUOTES, 'UTF-8') . "</strong> is maintained by the <a class='tooltip' rel='noopener noreferrer external' href='https://xoops.org/' title='Visit XOOPS Community'>XOOPS Community</a></div>";

xoops_cp_footer();
