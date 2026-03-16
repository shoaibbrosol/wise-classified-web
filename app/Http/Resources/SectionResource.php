<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @param \Illuminate\Http\Request $request
	 * @return array
	 */
	public function toArray(Request $request): array
	{
		return [
			'belongs_to' => $this['belongs_to'] ?? null,
			'key'        => $this['key'] ?? null,
			'data'       => $this['data'] ?? null,
			'options'    => $this['options'] ?? [],
			'lft'        => $this['lft'] ?? 0,
		];
	}
}
