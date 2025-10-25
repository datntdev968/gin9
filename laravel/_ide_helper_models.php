<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int|null $parent_id
 * @property int $level
 * @property string|null $code
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $content
 * @property string|null $image
 * @property string|null $banner
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property int $position
 * @property bool $is_featured
 * @property bool $published
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Catalogue> $children
 * @property-read int|null $children_count
 * @property-read Catalogue|null $parent
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereBanner($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereIsFeatured($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue wherePublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereSeoDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereSeoTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Catalogue withoutTrashed()
 */
	class Catalogue extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Example newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Example newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Example query()
 */
	class Example extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $path
 * @property string $format
 * @property int|null $size
 * @property int|null $width
 * @property int|null $height
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereHeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereWidth($value)
 */
	class Media extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $google_id
 * @property string|null $avatar
 * @property string|null $birthday
 * @property string|null $gender
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $status
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBirthday($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGoogleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent implements \PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject {}
}

