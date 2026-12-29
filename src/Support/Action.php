<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

enum Action: string
{
    case Config = 'config';
    case Image = 'image';
    case Scrawl = 'scrawl';
    case Video = 'video';
    case Audio = 'audio';
    case File = 'file';
    case ListImage = 'listimage';
    case ListFile = 'listfile';
    case CatchImage = 'catchimage';
}
