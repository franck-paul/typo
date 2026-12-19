<?php

/**
 * @brief typo, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\typo;

use Dotclear\App;
use Dotclear\Helper\Html\Form\Checkbox;
use Dotclear\Helper\Html\Form\Div;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Note;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Radio;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Html;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

class Manage
{
    use TraitProcess;

    /**
     * Initializes the page.
     */
    public static function init(): bool
    {
        // Manageable only by super-admin
        return self::status(My::checkContext(My::MANAGE));
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        // Saving new configuration
        if (!empty($_POST['saveconfig'])) {
            try {
                $active            = !empty($_POST['typo_active']);
                $entries           = !empty($_POST['typo_entries']);
                $entries_titles    = !empty($_POST['typo_entries_titles']);
                $comments          = !empty($_POST['typo_comments']);
                $categories        = !empty($_POST['typo_categories']);
                $categories_titles = !empty($_POST['typo_categories_titles']);
                $medias            = !empty($_POST['typo_medias']);
                $simplemenu        = !empty($_POST['typo_simplemenu']);
                $blogroll          = !empty($_POST['typo_blogroll']);

                $dashes_mode = is_numeric($dashes_mode = $_POST['typo_dashes_mode']) ? (int) $dashes_mode : (int) SmartyPants::SMARTYPANTS_ATTR;

                $settings = My::settings();
                $settings->put('active', $active, App::blogWorkspace()::NS_BOOL);
                $settings->put('entries', $entries, App::blogWorkspace()::NS_BOOL);
                $settings->put('entries_titles', $entries_titles, App::blogWorkspace()::NS_BOOL);
                $settings->put('comments', $comments, App::blogWorkspace()::NS_BOOL);
                $settings->put('categories', $categories, App::blogWorkspace()::NS_BOOL);
                $settings->put('categories_titles', $categories_titles, App::blogWorkspace()::NS_BOOL);
                $settings->put('medias', $medias, App::blogWorkspace()::NS_BOOL);
                $settings->put('simplemenu', $simplemenu, App::blogWorkspace()::NS_BOOL);
                $settings->put('blogroll', $blogroll, App::blogWorkspace()::NS_BOOL);
                $settings->put('dashes_mode', $dashes_mode, App::blogWorkspace()::NS_INT);
                App::blog()->triggerBlog();
                App::backend()->notices()->addSuccessNotice(__('Configuration successfully updated.'));
                My::redirect();
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        // Getting current parameters
        $settings          = My::settings();
        $active            = $settings->getBool('active', false);
        $entries           = $settings->getBool('entries', false);
        $entries_titles    = $settings->getBool('entries_titles', false);
        $comments          = $settings->getBool('comments', false);
        $categories        = $settings->getBool('categories', false);
        $categories_titles = $settings->getBool('categories_titles', false);
        $medias            = $settings->getBool('medias', false);
        $simplemenu        = $settings->getBool('simplemenu', false);
        $blogroll          = $settings->getBool('blogroll', false);

        $dashes_mode = $settings->getInt('dashes_mode', false) ?: (int) SmartyPants::SMARTYPANTS_ATTR;

        $dashes_mode_options = [
            (int) SmartyPants::SMARTYPANTS_ATTR_EM2_EN0 => __('"--" for em-dashes; no en-dash support (default)'),
            (int) SmartyPants::SMARTYPANTS_ATTR_EM3_EN2 => __('"---" for em-dashes; "--" for en-dashes'),
            (int) SmartyPants::SMARTYPANTS_ATTR_EM2_EN3 => __('"--" for em-dashes; "---" for en-dashes'),
        ];
        $modes = [];
        $i     = 0;
        foreach ($dashes_mode_options as $k => $v) {
            $modes[] = (new Para())->items([
                (new Radio(['typo_dashes_mode', 'dashes_mode-' . $i], $dashes_mode === $k))
                    ->value($k)
                    ->label((new Label($v, Label::INSIDE_TEXT_AFTER))),
            ]);
            ++$i;
        }

        App::backend()->page()->openModule(
            My::name(),
            My::cssLoad('admin.css') . App::backend()->page()->jsConfirmClose('typo')
        );

        echo App::backend()->page()->breadcrumb(
            [
                Html::escapeHTML(App::blog()->name()) => '',
                __('Typographic replacements')        => '',
            ]
        );
        echo App::backend()->notices()->getNotices();

        echo (new Form('typo'))
            ->action(App::backend()->getPageURL())
            ->method('post')
            ->fields([
                (new Para())
                    ->items([
                        (new Checkbox('typo_active', $active))
                            ->value(1)
                            ->label((new Label(__('Enable typographic replacements for this blog'), Label::INSIDE_TEXT_AFTER))),
                    ]),
                (new Div())
                    ->class('multicolumns')
                    ->items([
                        (new Fieldset())
                            ->legend((new Legend(__('Enable typographic replacements for'))))
                            ->fields([
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_entries_titles', $entries_titles))
                                            ->value(1)
                                            ->label((new Label(__('Entry titles'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_entries', $entries))
                                            ->value(1)
                                            ->label((new Label(__('Entry contents'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_comments', $comments))
                                            ->value(1)
                                            ->label((new Label(__('Comment contents'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Note())
                                    ->class('form-note')
                                    ->text(__('Excluding trackbacks')),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_categories_titles', $categories_titles))
                                            ->value(1)
                                            ->label((new Label(__('Category titles'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_categories', $categories))
                                            ->value(1)
                                            ->label((new Label(__('Category descriptions'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_medias', $medias))
                                            ->value(1)
                                            ->label((new Label(__('Media titles, alternate texts and descriptions'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_simplemenu', $simplemenu))
                                            ->value(1)
                                            ->label((new Label(__('Simple menu item labels and descriptions'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('typo_blogroll', $blogroll))
                                            ->value(1)
                                            ->label((new Label(__('Blogroll titles, descriptions and categories'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                            ]),
                        (new Fieldset())
                            ->legend(new Legend(__('Dashes replacement mode')))
                            ->fields($modes),
                    ]),
                (new Para())
                    ->items([
                        (new Submit(['saveconfig'], __('Save configuration')))
                            ->accesskey('s'),
                        ...My::hiddenFields(),
                    ]),

            ])
            ->render();

        App::backend()->page()->closeModule();
    }
}
