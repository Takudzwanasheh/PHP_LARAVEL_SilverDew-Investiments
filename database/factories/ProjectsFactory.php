<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Projects>
 */
class ProjectsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $imagelist = ["https://www.simplybusiness.co.uk/wp-content/uploads/sites/3/2024/05/2024-predictions-for-tradespeople.jpeg?w=1024",
        "https://www.machinerypartner.com/_next/image?url=https%3A%2F%2Fcdn.sanity.io%2Fimages%2Fyhrhi1m6%2Fproduction%2Fe7f6e4e65ea8e4d5fba08f83e869deb92281884d-993x706.webp%3Frect%3D0%2C74%2C993%2C559%26w%3D800%26h%3D450&w=3840&q=75&dpl=dpl_2Di2Ny24J8hrT1rWKcYzAC9EejpA",
        "https://5.imimg.com/data5/AN/BH/KW/SELLER-6373950/all-types-construction-workers.png",
        "https://www.clarisdesignbuild.com/wp-content/uploads/2024/06/w-to-Read-Construction-Blueprints-Like-a-Pro-1.jpg",
        "https://www.billwarch.com/uploadedFiles/File/news_Image_1476199849.jpeg"

        ];
        return [
            "name"=> $this->faker->name,
            "description"=> $this->faker->text,
            "image"=> $this->faker->randomElement($imagelist),
        ];
    }
}
