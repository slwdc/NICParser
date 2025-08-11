<?php

declare(strict_types=1);

namespace SLWDC\NICParser;


use DateTime;
use SLWDC\NICParser\Exception\BadMethodCallException;
use SLWDC\NICParser\Exception\InvalidArgumentException;

class Builder {

    private DateTime $birthday;
    private string $gender;
    private string $serial_number;

    /**
     * Set the builder from an existing Parser instance
     *
     * @param Parser $parser The parser to copy data from
     * @return void
     */
    public function setParser(Parser $parser): void {
        $this->birthday = $parser->getBirthday();
        $this->gender = $parser->getGender();
        $this->serial_number = $parser->getSerialNumber();
    }

    /**
     * Set the birthday for the NIC
     *
     * @param DateTime $date The birthday date
     * @return self
     */
    public function setBirthday(DateTime $date): self {
        $this->birthday = clone $date;

        return $this;
    }

    /**
     * Set the gender for the NIC
     *
     * @param string $gender 'M' for male, 'F' for female
     * @return self
     * @throws InvalidArgumentException If gender is not 'M' or 'F'
     */
    public function setGender(string $gender = 'M'): self {
        if ($gender === 'M' || $gender === 'F') {
            $this->gender = $gender;

            return $this;
        }
        throw new InvalidArgumentException('Unknown gender. Allowed values are: "M" and "F"');
    }

    /**
     * Set the serial number for the ID
     *
     * @param string|int $serial_number The serial number (will be converted to string)
     * @return self
     * @throws InvalidArgumentException If serial number is empty or invalid
     */
    public function setSerialNumber($serial_number): self {
        $serial_string = (string)$serial_number;
        if (empty($serial_string) || !ctype_digit($serial_string)) {
            throw new InvalidArgumentException('Serial number must be a non-empty numeric string or integer');
        }
        $this->serial_number = $serial_string;

        return $this;
    }

    /**
     * Generate the NIC number from the set components
     *
     * @return string The generated NIC number
     * @throws BadMethodCallException If required fields are not set
     */
    public function getNumber(): string {
        $this->checkBuilderFields();

        $year = $this->birthday->format('Y');
        $start_date = (new DateTime())->setDate((int)$year, 1, 1)->setTime(0, 0);
        $birth_date_count = (int)$this->birthday->diff($start_date)->format('%a');

        ++$birth_date_count;

        if ($this->gender === 'F') {
            $birth_date_count += 500;
        }

        $serial = $this->serial_number;

        return "{$year}{$birth_date_count}{$serial}";
    }

    /**
     * Check if all required fields are set for building
     *
     * @return void
     * @throws BadMethodCallException If any required field is missing
     */
    public function checkBuilderFields(): void {
        if (!isset($this->birthday)) {
            throw new BadMethodCallException('Attempting to build ID number without a valid birthday set.');
        }
        if (!isset($this->gender)) {
            throw new BadMethodCallException('Attempting to build ID number without a valid gender set.');
        }
        if (!isset($this->serial_number)) {
            throw new BadMethodCallException('Attempting to build ID number without a valid serial number set.');
        }
    }
}
