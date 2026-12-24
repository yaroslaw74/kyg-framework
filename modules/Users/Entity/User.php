<?php

/**
 * KYG Framework for Business.
 *
 * @category   Entity
 *
 * @version    1.0.0
 *
 * @copyright  Copyright (c) Kataev Yaroslav
 * @license    GNU General Public License version 3 or later, see LICENSE
 */
declare(strict_types=1);

namespace App\Modules\Users\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Modules\Users\Enum\UserStatus;
use App\Modules\Users\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Blameable\Traits\BlameableEntity;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Gedmo\Uploadable\Mapping\Validator;
use libphonenumber\PhoneNumber;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ApiResource]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users__user')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_USERNAME', fields: ['username'])]
#[UniqueEntity(fields: ['username'], message: 'There is already an account with this username')]
#[Gedmo\SoftDeleteable]
#[Gedmo\Uploadable(allowOverwrite: true, appendNumber: true, filenameGenerator: Validator::FILENAME_GENERATOR_SHA1)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use BlameableEntity;
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'username', type: Types::STRING, length: 180, unique: true, nullable: true)]
    private ?string $username = null;

    #[ORM\Column(name: 'email', type: Types::STRING, unique: true, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 180, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(name: 'surname', type: Types::STRING, length: 180, nullable: true)]
    private ?string $surname = null;

    #[ORM\Column(name: 'locale', type: Types::STRING, length: 20, nullable: true)]
    private ?string $locale = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column(name: 'roles', type: Types::JSON)]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column(name: 'password', type: Types::STRING, nullable: true)]
    private ?string $password = null;

    #[ORM\Column(name: 'gravatar', type: Types::STRING, nullable: true)]
    private ?string $gravatar = null;

    #[ORM\Column(name: 'avatar', type: Types::STRING, nullable: true)]
    #[Gedmo\UploadableFileName]
    private ?string $avatar = null;

    #[ORM\Column(name: 'status', enumType: UserStatus::class, options: ['default' => UserStatus::NEW])]
    private UserStatus $status = UserStatus::NEW;

    #[ORM\Column(name: 'phone_number', type: 'phone_number', nullable: true)]
    /** @phpstan-ignore doctrine.descriptorNotFound */
    private ?PhoneNumber $phoneNumber = null;

    #[ORM\Column(name: 'is_verified', type: Types::BOOLEAN, options: ['default' => false])]
    private bool $isVerified = false;

    #[ORM\Column(name: 'facebook_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $facebookUserId = null;

    #[ORM\Column(name: 'yandex_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $yandexUserId = null;

    #[ORM\Column(name: 'google_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $googleUserId = null;

    #[ORM\Column(name: 'linkedin_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $linkedinUserId = null;

    #[ORM\Column(name: 'mail_ru_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $mailruUserId = null;

    #[ORM\Column(name: 'odnoklassniki_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $odnoklassnikiUserId = null;

    #[ORM\Column(name: 'x_twitter_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $xTwitterUserId = null;

    #[ORM\Column(name: 'vkontakte_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $vkontakteUserId = null;

    #[ORM\Column(name: 'github_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $githubUserId = null;

    #[ORM\Column(name: 'amazon_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $amazonUserId = null;

    #[ORM\Column(name: 'instagram_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $instagramUserId = null;

    #[ORM\Column(name: 'twitch_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $twitchUserId = null;

    #[ORM\Column(name: 'yahoo_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $yahooUserId = null;

    #[ORM\Column(name: 'spotify_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $spotifyUserId = null;

    #[ORM\Column(name: 'trello_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $trelloUserId = null;

    #[ORM\Column(name: 'dropbox_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $dropboxUserId = null;

    #[ORM\Column(name: 'flickr_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $flickrUserId = null;

    #[ORM\Column(name: 'windows_live_user_id', type: Types::STRING, unique: true, nullable: true)]
    private ?string $windowsLiveUserId = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSurname(): ?string
    {
        return $this->surname;
    }

    public function setSurname(?string $surname): static
    {
        $this->surname = $surname;

        return $this;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): static
    {
        $this->locale = $locale;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    public function getGravatar(): ?string
    {
        return $this->gravatar;
    }

    public function setGravatar(?string $gravatar): static
    {
        $this->gravatar = $gravatar;

        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): void
    {
        $this->avatar = $avatar;
    }

    public function getStatus(): UserStatus
    {
        return $this->status;
    }

    public function setStatus(UserStatus $status): void
    {
        $this->status = $status;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): void
    {
        $this->isVerified = $isVerified;
    }

    public function getPhoneNumber(): ?PhoneNumber
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?PhoneNumber $phoneNumber): void
    {
        $this->phoneNumber = $phoneNumber;
    }

    public function getFacebookUserId(): ?string
    {
        return $this->facebookUserId;
    }

    public function setFacebookUserId(?string $facebookUserId): static
    {
        $this->facebookUserId = $facebookUserId;

        return $this;
    }

    public function getYandexUserId(): ?string
    {
        return $this->yandexUserId;
    }

    public function setYandexUserId(?string $yandexUserId): static
    {
        $this->yandexUserId = $yandexUserId;

        return $this;
    }

    public function getGoogleUserId(): ?string
    {
        return $this->googleUserId;
    }

    public function setGoogleUserId(?string $googleUserId): static
    {
        $this->googleUserId = $googleUserId;

        return $this;
    }

    public function getLinkedinUserId(): ?string
    {
        return $this->linkedinUserId;
    }

    public function setLinkedinUserId(?string $linkedinUserId): static
    {
        $this->linkedinUserId = $linkedinUserId;

        return $this;
    }

    public function getMailruUserId(): ?string
    {
        return $this->mailruUserId;
    }

    public function setMailru(?string $mailruUserId): static
    {
        $this->mailruUserId = $mailruUserId;

        return $this;
    }

    public function getOdnoklassnikiUserId(): ?string
    {
        return $this->odnoklassnikiUserId;
    }

    public function setOdnoklassnikiUserId(?string $odnoklassnikiUserId): static
    {
        $this->odnoklassnikiUserId = $odnoklassnikiUserId;

        return $this;
    }

    public function getXTwitterUserId(): ?string
    {
        return $this->xTwitterUserId;
    }

    public function setXTwitterUserId(?string $xTwitterUserId): static
    {
        $this->xTwitterUserId = $xTwitterUserId;

        return $this;
    }

    public function getVkontakteUserId(): ?string
    {
        return $this->vkontakteUserId;
    }

    public function setVkontakteUserId(?string $vkontakteUserId): static
    {
        $this->vkontakteUserId = $vkontakteUserId;

        return $this;
    }

    public function getGithubUserId(): ?string
    {
        return $this->githubUserId;
    }

    public function setGithubUserId(?string $githubUserId): static
    {
        $this->githubUserId = $githubUserId;

        return $this;
    }

    public function getAmazonUserId(): ?string
    {
        return $this->amazonUserId;
    }

    public function setAmazonUserId(?string $amazonUserId): static
    {
        $this->amazonUserId = $amazonUserId;

        return $this;
    }

    public function getInstagramUserId(): ?string
    {
        return $this->instagramUserId;
    }

    public function setInstagramUserId(?string $instagramUserId): static
    {
        $this->instagramUserId = $instagramUserId;

        return $this;
    }

    public function getTwitchUserId(): ?string
    {
        return $this->twitchUserId;
    }

    public function setTwitchUserId(?string $twitchUserId): static
    {
        $this->twitchUserId = $twitchUserId;

        return $this;
    }

    public function getYahooUserId(): ?string
    {
        return $this->yahooUserId;
    }

    public function setYahoo(?string $yahooUserId): static
    {
        $this->yahooUserId = $yahooUserId;

        return $this;
    }

    public function getSpotifyUserId(): ?string
    {
        return $this->spotifyUserId;
    }

    public function setSpotifyUserId(?string $spotifyUserId): static
    {
        $this->spotifyUserId = $spotifyUserId;

        return $this;
    }

    public function getTrelloUserId(): ?string
    {
        return $this->trelloUserId;
    }

    public function setTrelloUserId(?string $trelloUserId): static
    {
        $this->trelloUserId = $trelloUserId;

        return $this;
    }

    public function getDropboxUserId(): ?string
    {
        return $this->dropboxUserId;
    }

    public function setDropboxUserId(?string $dropboxUserId): static
    {
        $this->dropboxUserId = $dropboxUserId;

        return $this;
    }

    public function getFlickrUserId(): ?string
    {
        return $this->flickrUserId;
    }

    public function setFlickrUserId(?string $flickrUserId): static
    {
        $this->flickrUserId = $flickrUserId;

        return $this;
    }

    public function getWindowsLiveUserId(): ?string
    {
        return $this->windowsLiveUserId;
    }

    public function setWindowsLiveUserId(?string $windowsLiveUserId): static
    {
        $this->windowsLiveUserId = $windowsLiveUserId;

        return $this;
    }
}
