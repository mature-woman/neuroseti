<?php

declare(strict_types=1);

namespace mirzaev\neuroseti;

/**
 * Neural network
 *
 * Types of neural networks
 *
 * @package mirzaev\neuroseti
 *
 * @license http://www.wtfpl.net/ Do What The Fuck You Want To Public License
 * @author Arsen Mirzaev Tatyano-Muradovich <arsen@mirzaev.sexy>
 */
enum network: string
{
	// OpenAI GPT-4
	case gpt_4_1 = 'GPT-4.1';
	case gpt_4_1_mini = 'GPT-4.1 mini';
	case gpt_4_1_nano = 'GPT-4.1 nano';
	case o_4_mini = 'o4-mini';

	// OpenAI GPT-5
	case gpt_5 = 'GPT-5';
	case gpt_5_mini = 'GPT-5 mini';
	case gpt_5_nano = 'GPT-5 nano';
	case gpt_5_pro = 'GPT-5 pro';

	// OpenAI GPT RealTime
	case gpt_realtime = 'GPT realtime';
	case gpt_realtime_mini = 'GPT realtime mini';

	// OpenAI Sora 2
	case sora_2 = 'Sora 2';
	case sora_2_pro = 'Sora 2 pro';

	// OpenAI Image Generation
	case gpt_image_1 = 'GPT image 1';
	case gpt_image_1_mini = 'GPT image 1 mini';
}

