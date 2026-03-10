- implement https://gravatar.com/ as an avatar handler
- check this function for online users
	public function is_online()
	{
		$_obf_0D030D21060933253B12060506241A3E131625061A5C22 = time();
		$_obf_0D0F3916063216313B1638021017290B103C3016403611 = strtotime($this->last_online);
		if( round(abs($_obf_0D030D21060933253B12060506241A3E131625061A5C22 - $_obf_0D0F3916063216313B1638021017290B103C3016403611) / 60, 2) <= 5 ) 
		{
			return true;
		}
		else
		{
			return false;
		}
	}