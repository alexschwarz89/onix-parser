<?php

namespace Ribal\Onix\Product;

use Ribal\Onix\CodeList\CodeList161;

class ResourceVersion
{

    /**
     * ResourceForm
     *
     * @var CodeList
     */
    protected $ResourceForm;

    /**
     * ResourceLink
     *
     * @var string
     */
    protected $ResourceLink;

    /**
     * ContentDate
     *
     * @var array|ContentDate
     */
    protected $ContentDate = [];

    /**
     * Set ResourceForm
     *
     * @param CodeList161 $ResourceForm
     * @return void
     */
    public function setResourceForm(CodeList161 $ResourceForm)
    {
        $this->ResourceForm = $ResourceForm;
    }

    /**
     * Set ResourceLink
     *
     * @param string $ResourceLink
     * @return void
     */
    public function setResourceLink(string $ResourceLink)
    {
        $this->ResourceLink = $ResourceLink;
    }

    /**
     * Get ResourceForm
     *
     * @return CodeList
     */
    public function getResourceForm()
    {
        return $this->ResourceForm;
    }

    /**
     * Get ResourceLink
     *
     * @return string
     */
    public function getResourceLink()
    {
        return $this->ResourceLink;
    }
    
    /**
     * Check if the resource has a link set
     */
    public function hasLink()
    {
    	return $this->ResourceLink !== null;
    }

    /**
     * Add a new ContentDate
     *
     * @param ContentDate $ContentDate
     * @return void
     */
    public function addContentDate(ContentDate $ContentDate)
    {
        $this->ContentDate[] = $ContentDate;
    }

    /**
     * Remove ContentDate
     *
     * @param ContentDate $ContentDate
     * @return void
     */
    public function removeContentDate(ContentDate $ContentDate)
    {
    }

    /**
     * Get ContentDates
     *
     * @return array
     */
    public function getContentDate()
    {
        return $this->ContentDate;
    }

    /**
     * Get ContentDates
     *
     * @return ContentDate[]
     */
    public function getContentDates(): array
    {
        return $this->ContentDate;
    }

    /**
     * Get the ContentDate for a given ContentDateRole code (x429), e.g. '17' ("last updated")
     *
     * @param string $role
     * @return ContentDate|null
     */
    public function getContentDateByRole(string $role): ?ContentDate
    {
        foreach ($this->ContentDate as $contentDate) {
            $dateRole = $contentDate->getContentDateRole();
            if ($dateRole !== null && $dateRole->getCode() === $role) {
                return $contentDate;
            }
        }

        return null;
    }

}
