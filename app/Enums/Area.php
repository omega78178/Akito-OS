<?php

namespace App\Enums;

enum Area: string
{
    case School = 'school';
    case Piano = 'piano';
    case Fitness = 'fitness';
    case Development = 'development';
    case Finance = 'finance';
    case Productivity = 'productivity';

    /**
     * Label, icoon en kleur voor een gebied (ook voor onbekende waarden).
     *
     * @return array{label: string, icon: string, color: string}
     */
    public static function meta(?string $key): array
    {
        $area = self::tryFrom((string) $key);

        return [
            'label' => $area ? $area->name : ucfirst((string) $key),
            'icon' => $area?->icon() ?? 'squares-2x2',
            'color' => $area?->color() ?? 'border-slate-400/40 bg-slate-500/15 text-slate-300',
        ];
    }

    public function icon(): string
    {
        return match ($this) {
            self::School => 'academic-cap',
            self::Piano => 'musical-note',
            self::Fitness => 'fire',
            self::Development => 'code-bracket',
            self::Finance => 'banknotes',
            self::Productivity => 'check-circle',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::School => 'border-blue-400/40 bg-blue-500/15 text-blue-300',
            self::Piano => 'border-violet-400/40 bg-violet-500/15 text-violet-300',
            self::Fitness => 'border-orange-400/40 bg-orange-500/15 text-orange-300',
            self::Development => 'border-emerald-400/40 bg-emerald-500/15 text-emerald-300',
            self::Finance => 'border-amber-400/40 bg-amber-500/15 text-amber-300',
            self::Productivity => 'border-sky-400/40 bg-sky-500/15 text-sky-300',
        };
    }
}
