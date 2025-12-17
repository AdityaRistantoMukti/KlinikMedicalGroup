<?php

namespace App\Livewire;

use App\Models\LandingPageSettings;
use Livewire\Component;

class ManageLandingPage extends Component
{
    public $activeTab = 'navbar';
    public $settings;

    // Navbar
    public $navbar_brand_text;
    public $navbar_logo_path;
    public $navbar_menu_items = [];

    // Hero
    public $hero_badge;
    public $hero_title;
    public $hero_subtitle;
    public $hero_description;
    public $hero_buttons = [];
    public $hero_image_path;
    public $hero_floating_elements = [];

    // Stats
    public $stats = [];

    // Profile
    public $profile_text;
    public $profile_image_path;
    public $profile_description;

    // Facilities Header
    public $facilities_header_badge;
    public $facilities_header_title;
    public $facilities_header_description;

    // Certificates Header
    public $certificates_header_badge;
    public $certificates_header_title;
    public $certificates_header_description;

    // Services
    public $services = [];

    // Footer
    public $footer_profile_title;
    public $footer_profile_desc;
    public $footer_social_media = [];
    public $footer_services_list = [];
    public $footer_contacts = [];

    public function mount()
    {
        $this->settings = LandingPageSettings::first();
        if ($this->settings) {
            $this->loadData();
        } else {
            // Initialize with default empty data
            $this->navbar_menu_items = [];
            $this->hero_buttons = [];
            $this->hero_floating_elements = [];
            $this->stats = [];
            $this->services = [];
            $this->footer_social_media = [];
            $this->footer_services_list = [];
            $this->footer_contacts = [];
        }
    }

    public function loadData()
    {
        // Navbar
        $this->navbar_brand_text = $this->settings->navbar['brand_text'] ?? '';
        $this->navbar_logo_path = $this->settings->navbar['logo_path'] ?? '';
        $this->navbar_menu_items = $this->settings->navbar['menu_items'] ?? [];

        // Hero
        $this->hero_badge = $this->settings->hero['badge'] ?? '';
        $this->hero_title = $this->settings->hero['title'] ?? '';
        $this->hero_subtitle = $this->settings->hero['subtitle'] ?? '';
        $this->hero_description = $this->settings->hero['description'] ?? '';
        $this->hero_buttons = $this->settings->hero['buttons'] ?? [];
        $this->hero_image_path = $this->settings->hero['image_path'] ?? '';
        $this->hero_floating_elements = $this->settings->hero['floating_elements'] ?? [];

        // Stats
        $this->stats = $this->settings->stats ?? [];

        // Profile
        $this->profile_text = $this->settings->profile['text'] ?? '';
        $this->profile_image_path = $this->settings->profile['image_path'] ?? '';
        $this->profile_description = $this->settings->profile['description'] ?? '';

        // Facilities Header
        $this->facilities_header_badge = $this->settings->facilities_header['badge'] ?? '';
        $this->facilities_header_title = $this->settings->facilities_header['title'] ?? '';
        $this->facilities_header_description = $this->settings->facilities_header['description'] ?? '';

        // Certificates Header
        $this->certificates_header_badge = $this->settings->certificates_header['badge'] ?? '';
        $this->certificates_header_title = $this->settings->certificates_header['title'] ?? '';
        $this->certificates_header_description = $this->settings->certificates_header['description'] ?? '';

        // Services
        $this->services = $this->settings->services ?? [];

        // Footer
        $this->footer_profile_title = $this->settings->footer['profile_title'] ?? '';
        $this->footer_profile_desc = $this->settings->footer['profile_desc'] ?? '';
        $this->footer_social_media = $this->settings->footer['social_media'] ?? [];
        $this->footer_services_list = $this->settings->footer['services_list'] ?? [];
        $this->footer_contacts = $this->settings->footer['contacts'] ?? [];
    }

    public function save()
    {
        $data = [
            'navbar' => [
                'brand_text' => $this->navbar_brand_text,
                'logo_path' => $this->navbar_logo_path,
                'menu_items' => $this->navbar_menu_items,
            ],
            'hero' => [
                'badge' => $this->hero_badge,
                'title' => $this->hero_title,
                'subtitle' => $this->hero_subtitle,
                'description' => $this->hero_description,
                'buttons' => $this->hero_buttons,
                'image_path' => $this->hero_image_path,
                'floating_elements' => $this->hero_floating_elements,
            ],
            'stats' => $this->stats,
            'profile' => [
                'text' => $this->profile_text,
                'image_path' => $this->profile_image_path,
                'description' => $this->profile_description,
            ],
            'facilities_header' => [
                'badge' => $this->facilities_header_badge,
                'title' => $this->facilities_header_title,
                'description' => $this->facilities_header_description,
            ],
            'certificates_header' => [
                'badge' => $this->certificates_header_badge,
                'title' => $this->certificates_header_title,
                'description' => $this->certificates_header_description,
            ],
            'services' => $this->services,
            'footer' => [
                'profile_title' => $this->footer_profile_title,
                'profile_desc' => $this->footer_profile_desc,
                'social_media' => $this->footer_social_media,
                'services_list' => $this->footer_services_list,
                'contacts' => $this->footer_contacts,
            ],
        ];

        if ($this->settings) {
            $this->settings->update($data);
        } else {
            LandingPageSettings::create($data);
            $this->settings = LandingPageSettings::first();
        }

        session()->flash('message', 'Landing page settings updated successfully.');
    }

    public function addMenuItem()
    {
        $this->navbar_menu_items[] = ['text' => '', 'href' => ''];
    }

    public function removeMenuItem($index)
    {
        unset($this->navbar_menu_items[$index]);
        $this->navbar_menu_items = array_values($this->navbar_menu_items);
    }

    public function addHeroButton()
    {
        $this->hero_buttons[] = ['text' => '', 'href' => '', 'type' => 'active'];
    }

    public function removeHeroButton($index)
    {
        unset($this->hero_buttons[$index]);
        $this->hero_buttons = array_values($this->hero_buttons);
    }

    public function addFloatingElement()
    {
        $this->hero_floating_elements[] = ['text' => '', 'subtext' => ''];
    }

    public function removeFloatingElement($index)
    {
        unset($this->hero_floating_elements[$index]);
        $this->hero_floating_elements = array_values($this->hero_floating_elements);
    }

    public function addStat()
    {
        $this->stats[] = ['number' => '', 'text' => '', 'icon' => ''];
    }

    public function removeStat($index)
    {
        unset($this->stats[$index]);
        $this->stats = array_values($this->stats);
    }

    public function addService()
    {
        $this->services[] = ['title' => '', 'description' => '', 'icon' => '', 'color' => 'primary'];
    }

    public function removeService($index)
    {
        unset($this->services[$index]);
        $this->services = array_values($this->services);
    }

    public function addSocialMedia()
    {
        $this->footer_social_media[] = ['platform' => '', 'url' => ''];
    }

    public function removeSocialMedia($index)
    {
        unset($this->footer_social_media[$index]);
        $this->footer_social_media = array_values($this->footer_social_media);
    }

    public function addServiceList()
    {
        $this->footer_services_list[] = '';
    }

    public function removeServiceList($index)
    {
        unset($this->footer_services_list[$index]);
        $this->footer_services_list = array_values($this->footer_services_list);
    }

    public function addContact()
    {
        $this->footer_contacts[] = ['type' => '', 'value' => ''];
    }

    public function removeContact($index)
    {
        unset($this->footer_contacts[$index]);
        $this->footer_contacts = array_values($this->footer_contacts);
    }

    public function render()
    {
        return view('livewire.manage-landing-page');
    }
}