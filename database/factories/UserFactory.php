<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),

            'username' => fake()->unique()->userName(),

            'password' => static::$password ??= Hash::make('password'),

            'role' => 'teller',

            'remember_token' => Str::random(10),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE STATES
    |--------------------------------------------------------------------------
    */

    public function owner(): static
    {
        return $this->state(fn () => [
            'role' => 'owner',
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
        ]);
    }

    public function teller(): static
    {
        return $this->state(fn () => [
            'role' => 'teller',
        ]);
    }
}
