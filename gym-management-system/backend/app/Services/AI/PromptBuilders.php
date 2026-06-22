<?php

namespace App\Services\AI;

use App\Models\Member;

class PromptBuilders
{
    public static function workoutPlan(Member $member, string $goal, array $constraints = []): AIRequest
    {
        $system = "You are an expert certified personal trainer. Generate a 7-day workout plan as STRICT JSON matching the schema. No prose.";
        $userMsg = json_encode([
            'member' => [
                'age' => $member->dob ? $member->dob->age : null,
                'gender' => $member->gender,
                'goal' => $goal,
            ],
            'constraints' => $constraints,
            'schema' => [
                'days' => [['day' => 'Mon', 'focus' => '...', 'items' => [['exercise' => '...', 'sets' => 3, 'reps' => '8-12', 'rest_seconds' => 60]]]],
            ],
        ], JSON_PRETTY_PRINT);

        return new AIRequest(
            system: $system,
            messages: [['role' => 'user', 'content' => $userMsg]],
            jsonSchema: ['type' => 'object'],
            maxTokens: 2000,
            temperature: 0.5,
        );
    }

    public static function dietPlan(Member $member, array $macros): AIRequest
    {
        $system = "You are a certified sports nutritionist. Return a 1-day Indian diet plan as STRICT JSON. No prose.";
        $userMsg = json_encode([
            'member' => ['age' => $member->dob?->age, 'gender' => $member->gender],
            'macros' => $macros,
            'schema' => ['meals' => [['meal' => 'breakfast', 'items' => [['item' => '...', 'quantity' => '...', 'calories' => 0]]]]],
        ]);
        return new AIRequest(system: $system, messages: [['role' => 'user', 'content' => $userMsg]], jsonSchema: ['type' => 'object']);
    }

    public static function reengagement(Member $member, int $daysInactive): AIRequest
    {
        $system = "Write a warm, personal 2-3 sentence WhatsApp message to re-engage a gym member. Use first name. No emojis.";
        return new AIRequest(
            system: $system,
            messages: [['role' => 'user', 'content' => "Member: {$member->first_name}, inactive for {$daysInactive} days."]],
            maxTokens: 200,
            temperature: 0.8,
        );
    }
}
