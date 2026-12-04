{{-- resources/views/livewire/admin/left-menu.blade.php - dTree 스타일 (Classic ASP 형식) --}}

@php
    $dtreeImg = fn ($name) => asset('images/dtree/' . $name);
@endphp

<div class="dtree [&_.dtree-img]:h-[22px] lg:[&_.dtree-img]:h-[18px] lg:[&_.dTreeNode]:min-h-[18px] lg:leading-[18px]">
    <div class="p-2">
        {{-- Root: 사이트명 --}}
        <div class="dTreeNode flex items-center cursor-pointer select-none"
            @click="if (! $event.target.closest('a')) window.location.href = @js(route('admin.index'))">
            <img src="{{ $dtreeImg('base.gif') }}" alt="" class="dtree-img w-[19px] shrink-0" />
            <a href="{{ route('admin.index') }}" class="node {{ request()->routeIs('admin.index') ? 'nodeSel' : '' }} ml-0.5" title="{{ config('app.name') }}">
                {{ config('app.name') }}
            </a>
        </div>
        @if($sidebarMenuCategories && $sidebarMenuCategories->count() > 0)
            @foreach($sidebarMenuCategories as $category)
                @php
                    $menus = $category->activeMenus;
                    $hasChildren = $menus->count() > 0;
                    $isLastCategory = $loop->last;
                @endphp
                <div class="dtree-node" x-data="window.dtreeNode('category-{{ $category->id }}')"
                    wire:key="sidebar-category-{{ $category->id }}" data-node-id="category-{{ $category->id }}">
                    {{-- 폴더 노드 (카테고리) --}}
                    @if($hasChildren)
                    <button type="button"
                        id="dtree-category-{{ $category->id }}-toggle"
                        class="dTreeNode w-full cursor-pointer select-none text-left"
                        aria-controls="dtree-category-{{ $category->id }}-children"
                        x-bind:aria-expanded="isOpen.toString()"
                        @click="toggleNode()">
                    @else
                    <div class="dTreeNode flex items-center">
                    @endif
                        <span class="dtree-indent flex items-center">
                            @if($hasChildren)
                                <img src="{{ $dtreeImg($isLastCategory ? 'plusbottom.gif' : 'plus.gif') }}" alt="" class="dtree-img"
                                    x-bind:src="isOpen ? @js($dtreeImg($isLastCategory ? 'minusbottom.gif' : 'minus.gif')) : @js($dtreeImg($isLastCategory ? 'plusbottom.gif' : 'plus.gif'))" />
                            @else
                                <img src="{{ $dtreeImg($isLastCategory ? 'joinbottom.gif' : 'join.gif') }}" alt="" class="dtree-img" />
                            @endif
                        </span>
                        <img src="{{ $dtreeImg('folder.gif') }}" alt="" class="dtree-img"
                            @if($hasChildren)
                                x-bind:src="isOpen ? @js($dtreeImg('folderopen.gif')) : @js($dtreeImg('folder.gif'))"
                            @endif
                        />
                        <span class="dtree-text ml-1">{{ $category->name }}</span>
                    @if($hasChildren)
                    </button>
                    @else
                    </div>
                    @endif
                    {{-- 하위 메뉴 --}}
                    @if($hasChildren)
                    <div id="dtree-category-{{ $category->id }}-children"
                        x-show="isOpen" x-cloak x-collapse class="dtree-children clip"
                        role="group" aria-labelledby="dtree-category-{{ $category->id }}-toggle">
                        @foreach($menus as $menu)
                            <div class="dTreeNode flex items-center cursor-pointer select-none"
                                wire:key="sidebar-menu-{{ $menu->id }}"
                                @click="if (! $event.target.closest('a')) { const link = $el.querySelector('a.node'); if (link?.target === '_blank') { window.open(link.href, '_blank', 'noopener'); } else if (link) { window.location.href = link.href; } }">
                                <span class="dtree-indent flex items-center shrink-0">
                                    <img src="{{ $dtreeImg($isLastCategory ? 'empty.gif' : 'line.gif') }}" alt="" class="dtree-img" />
                                    <img src="{{ $dtreeImg($loop->last ? 'joinbottom.gif' : 'join.gif') }}" alt="" class="dtree-img" />
                                </span>
                                @if(filled($menu->icon))
                                    <span class="inline-flex w-[18px] shrink-0 items-center justify-center *:size-3">
                                        <x-laravel-admin::admin.icon :name="$menu->icon" class="dtree-menu-icon dtree-menu-icon-page" />
                                    </span>
                                @else
                                    <img src="{{ $dtreeImg('page.gif') }}" alt="" class="dtree-img" />
                                @endif
                                @if($menu->target === '_blank')
                                    <a href="{{ $menu->url }}" target="_blank" title="{{ $menu->name }}"
                                        class="node ml-0.5 {{ $menu->isCurrentPage() ? 'nodeSel' : '' }}">
                                        {{ $menu->name }}
                                    </a>
                                    <img src="{{ $dtreeImg('globe.gif') }}" alt="" class="w-3 h-3 ml-1 opacity-60 flex-shrink-0" />
                                @else
                                    <a href="{{ $menu->url }}" target="{{ $menu->target ?? '_self' }}" title="{{ $menu->name }}"
                                        class="node ml-0.5 {{ $menu->isCurrentPage() ? 'nodeSel' : '' }}">
                                        {{ $menu->name }}
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="flex items-center justify-center px-4 py-4 text-gray-500 text-sm">
                등록된 메뉴가 없습니다.
            </div>
        @endif
    </div>
</div>
