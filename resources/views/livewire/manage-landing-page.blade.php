<div>
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Kelola Landing Page</h2>

        <!-- Tabs -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex space-x-8">
                @foreach(['navbar' => 'Navbar', 'hero' => 'Hero Section', 'stats' => 'Stats', 'profile' => 'Profile Klinik', 'facilities_header' => 'Header Fasilitas', 'certificates_header' => 'Header Sertifikat', 'services' => 'Services', 'footer' => 'Footer'] as $tab => $label)
                    <button
                        wire:click="$set('activeTab', '{{ $tab }}')"
                        class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === $tab ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="space-y-6">
            @if($activeTab === 'navbar')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Navbar</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Brand Text</label>
                            <input type="text" wire:model="navbar_brand_text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Logo Path</label>
                            <input type="text" wire:model="navbar_logo_path" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Menu Items</label>
                        @foreach($navbar_menu_items as $index => $item)
                            <div class="flex space-x-2 mb-2">
                                <input type="text" wire:model="navbar_menu_items.{{ $index }}.text" placeholder="Text" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <input type="text" wire:model="navbar_menu_items.{{ $index }}.href" placeholder="Href" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <button wire:click="removeMenuItem({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                            </div>
                        @endforeach
                        <button wire:click="addMenuItem" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Menu Item</button>
                    </div>
                </div>
            @elseif($activeTab === 'hero')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Hero Section</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Badge</label>
                                <input type="text" wire:model="hero_badge" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                <input type="text" wire:model="hero_title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subtitle</label>
                                <input type="text" wire:model="hero_subtitle" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Image Path</label>
                                <input type="text" wire:model="hero_image_path" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea wire:model="hero_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Buttons</label>
                            @foreach($hero_buttons as $index => $button)
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-2">
                                    <input type="text" wire:model="hero_buttons.{{ $index }}.text" placeholder="Text" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <input type="text" wire:model="hero_buttons.{{ $index }}.href" placeholder="Href" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <select wire:model="hero_buttons.{{ $index }}.type" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                        <option value="active">Active (Fill)</option>
                                        <option value="hover">Hover (Outline)</option>
                                    </select>
                                    <button wire:click="removeHeroButton({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            @endforeach
                            <button wire:click="addHeroButton" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Button</button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Floating Elements</label>
                            @foreach($hero_floating_elements as $index => $element)
                                <div class="flex space-x-2 mb-2">
                                    <input type="text" wire:model="hero_floating_elements.{{ $index }}.text" placeholder="Text" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <input type="text" wire:model="hero_floating_elements.{{ $index }}.subtext" placeholder="Subtext" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <button wire:click="removeFloatingElement({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            @endforeach
                            <button wire:click="addFloatingElement" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Floating Element</button>
                        </div>
                    </div>
                </div>
            @elseif($activeTab === 'stats')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Stats</h3>
                    <div>
                        @foreach($stats as $index => $stat)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 border border-gray-200 rounded-lg">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Number</label>
                                    <input type="text" wire:model="stats.{{ $index }}.number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Text</label>
                                    <input type="text" wire:model="stats.{{ $index }}.text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                </div>
                                <div class="flex items-end space-x-2">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Icon</label>
                                        <input type="text" wire:model="stats.{{ $index }}.icon" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    </div>
                                    <button wire:click="removeStat({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                        @endforeach
                        <button wire:click="addStat" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Stat</button>
                    </div>
                </div>
            @elseif($activeTab === 'profile')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Profile Klinik</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Text</label>
                            <textarea wire:model="profile_text" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Image Path</label>
                            <input type="text" wire:model="profile_image_path" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea wire:model="profile_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                    </div>
                </div>
            @elseif($activeTab === 'facilities_header')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Header Fasilitas</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Badge</label>
                            <input type="text" wire:model="facilities_header_badge" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" wire:model="facilities_header_title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea wire:model="facilities_header_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                    </div>
                </div>
            @elseif($activeTab === 'certificates_header')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Header Sertifikat</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Badge</label>
                            <input type="text" wire:model="certificates_header_badge" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" wire:model="certificates_header_title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea wire:model="certificates_header_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                    </div>
                </div>
            @elseif($activeTab === 'services')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Services</h3>
                    <div>
                        @foreach($services as $index => $service)
                            <div class="mb-4 p-4 border border-gray-200 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                        <input type="text" wire:model="services.{{ $index }}.title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Icon</label>
                                        <input type="text" wire:model="services.{{ $index }}.icon" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                                        <select wire:model="services.{{ $index }}.color" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                            <option value="primary">Primary</option>
                                            <option value="secondary">Secondary</option>
                                            <option value="green">Green</option>
                                        </select>
                                    </div>
                                    <div class="flex items-end">
                                        <button wire:click="removeService({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                    <textarea wire:model="services.{{ $index }}.description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                                </div>
                            </div>
                        @endforeach
                        <button wire:click="addService" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Service</button>
                    </div>
                </div>
            @elseif($activeTab === 'footer')
                <div>
                    <h3 class="text-lg font-semibold mb-4">Pengaturan Footer</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Profile Title</label>
                                <input type="text" wire:model="footer_profile_title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Profile Description</label>
                            <textarea wire:model="footer_profile_desc" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Social Media</label>
                            @foreach($footer_social_media as $index => $social)
                                <div class="flex space-x-2 mb-2">
                                    <input type="text" wire:model="footer_social_media.{{ $index }}.platform" placeholder="Platform" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <input type="text" wire:model="footer_social_media.{{ $index }}.url" placeholder="URL" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <button wire:click="removeSocialMedia({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            @endforeach
                            <button wire:click="addSocialMedia" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Social Media</button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Services List</label>
                            @foreach($footer_services_list as $index => $service)
                                <div class="flex space-x-2 mb-2">
                                    <input type="text" wire:model="footer_services_list.{{ $index }}" placeholder="Service" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <button wire:click="removeServiceList({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            @endforeach
                            <button wire:click="addServiceList" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Service</button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contacts</label>
                            @foreach($footer_contacts as $index => $contact)
                                <div class="flex space-x-2 mb-2">
                                    <input type="text" wire:model="footer_contacts.{{ $index }}.type" placeholder="Type" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <input type="text" wire:model="footer_contacts.{{ $index }}.value" placeholder="Value" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <button wire:click="removeContact({{ $index }})" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                                </div>
                            @endforeach
                            <button wire:click="addContact" class="mt-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Contact</button>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Save Button -->
        <div class="mt-8 flex justify-end">
            <button wire:click="save" class="px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary/90 transition-colors">
                Simpan Perubahan
            </button>
        </div>

        @if (session()->has('message'))
            <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('message') }}
            </div>
        @endif
    </div>
</div>