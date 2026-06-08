<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Theme;
use App\Models\ChatFolder;

class SettingsPage extends Component
{
    public $activeSection = 'themes';

    public $themeName = '';
    public $fontSize = 16;
    public $bubbleRadius = 12;
    public $themeColors = [];

    public $primaryColor = '#007aff';
    public $backgroundColor = '#f2f2f7';
    public $bubbleMineColor = '#007aff';
    public $bubbleOtherColor = '#ffffff';
    public $headerBgColor = '#ffffff';

    public $folderName = '';
    public $showFolderModal = false;

    public function switchSection($section)
    {
        $this->activeSection = $section;
    }

    public function toggleFolderModal()
    {
        $this->showFolderModal = !$this->showFolderModal;
    }

    public function createTheme()
    {
        $this->validate(['themeName' => 'required|string|max:255']);

        auth()->user()->themes()->create([
            'name' => $this->themeName,
            'font_size' => $this->fontSize,
            'bubble_corner_radius' => $this->bubbleRadius,
            'colors' => [
                'primary' => $this->primaryColor,
                'background' => $this->backgroundColor,
                'bubble_mine' => $this->bubbleMineColor,
                'bubble_other' => $this->bubbleOtherColor,
                'text_primary' => '#1c1c1e',
                'text_secondary' => '#8e8e93',
                'header_bg' => $this->headerBgColor,
                'tab_bg' => $this->backgroundColor,
            ],
        ]);

        $this->reset(['themeName']);
    }

    public function setActiveTheme($themeId)
    {
        $theme = Theme::findOrFail($themeId);
        if ($theme->user_id !== auth()->id()) return;

        auth()->user()->themes()->update(['is_active' => false]);
        $theme->update(['is_active' => true]);
    }

    public function deleteTheme($themeId)
    {
        $theme = Theme::findOrFail($themeId);
        if ($theme->user_id !== auth()->id()) return;
        $theme->delete();
    }

    public function createFolder()
    {
        $this->validate(['folderName' => 'required|string|max:255']);
        auth()->user()->chatFolders()->create(['name' => $this->folderName]);
        $this->reset(['folderName', 'showFolderModal']);
    }

    public function deleteFolder($folderId)
    {
        $folder = ChatFolder::findOrFail($folderId);
        if ($folder->user_id !== auth()->id()) return;
        $folder->delete();
    }

    public function render()
    {
        $user = auth()->user()->load(['themes', 'chatFolders.conversations', 'stickerPacks.stickers']);
        return view('livewire.settings-page', compact('user'));
    }
}
