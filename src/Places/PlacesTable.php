<?php

namespace Klxm\FluidWebsite\Places;

use Klxm\Maps\YForm\Location;
use Yakamara\YForm\Attribute\AsTable;
use Yakamara\YForm\Field\Checkbox;
use Yakamara\YForm\Field\Choice;
use Yakamara\YForm\Field\Text;
use Yakamara\YForm\Field\Textarea;
use Yakamara\YForm\Field\Url;
use Yakamara\YForm\Table\ListConfig;
use Yakamara\YForm\Table\Table;

// Only with YForm and the location field of klxm/maps
if (!class_exists(Table::class) || !class_exists(Location::class)) {
    return;
}

/** Demo „Orte (Beispiel)“ for the maps demo: data source fluid_website_places, profile fluid_website.places (sample rows: `fluid-website:places`) */
#[AsTable(Places::TABLE, label: 'Orte (Beispiel)', icon: 'fa-map-marker')]
final class PlacesTable extends Table
{
    public function fields(): iterable
    {
        yield Text::new('name')->label('translate:fluid_website_places_field_name')->required()->maxLength(191)->filterable();
        yield Choice::new('category')->label('translate:fluid_website_places_field_category')->options(static function (): array {
            $out = [];
            foreach (array_keys(Places::CATEGORIES) as $key) {
                $out[$key] = Places::t('cat_' . $key);
            }

            return $out;
        })->required()->filterable();
        yield Text::new('address')->label('translate:fluid_website_places_field_address')->maxLength(191)->filterable();
        yield Location::new('position')->label('translate:fluid_website_places_field_position')->required();
        yield Textarea::new('text')->label('translate:fluid_website_places_field_text');
        yield Textarea::new('text_en')->label('translate:fluid_website_places_field_text_en');
        yield Url::new('url')->label('translate:fluid_website_places_field_url');
        yield Checkbox::new('online')->label('translate:fluid_website_places_field_online')->default(true)->filterable();
    }

    public function list(ListConfig $list): ListConfig
    {
        return $list->columns('id', 'name', 'category', 'address', 'online')->sortBy('name');
    }
}
