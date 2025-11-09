<?php
	class trackingFactory extends parent_dataClass{
		
		public $stepped_num;
		public $positions;
		
		
		
		public function aT_count_stepBack($n, $arr, $mode){
			$stop = false;
			
			if($mode){
				if($n[0] < count($arr)){
					if($arr[$n[0]] == 0){
						$n[1][1][] = $arr[$n[0]];
					}else{
						$n[1][0] += 1;
						$n[1][0] = $n[1][0];
						$n[1][1][] = $n[1][0];
					}
					$n[0] += 1;
				}else{
					$stop = true;
				}
			}else{
				if($n[0]-1 >= 0){
					if($arr[$n[0]] == 0){
						$n[0] -= 1;
					}else{
						$n[1] = $n[0];
						$stop = true;
					}
				}else{
					if($n[0] >= 0 && $arr[$n[0]] != 0){
						$n[1] = $n[0];
					}
					$stop = true;
				}
			}
			
			if(!$stop){
				return $this->aT_count_stepBack($n, $arr, $mode);
			}else{
				return $n[1];
			}
		}
		
		public function stepBack_trackedReg($n, $max_n, $reg_pos, $i){
			$new_pos = $this->aT_count_stepBack(array($i, $i), $reg_pos, false);
			$this->positions[] = $reg_pos[$new_pos];
			if($n < $max_n && $new_pos > 0){
				$this->stepBack_trackedReg($n+=1, $max_n, $reg_pos, $new_pos-=1);
			}
		}
		
		public function getAll_previous_tracked($n, $i, $pos, $new_pos){
			if($n <= $i){
				if($pos[$n] != 0){
					$new_pos[] = $n;
				}
				return $this->getAll_previous_tracked($n+=1, $i, $pos, $new_pos);
			}else{
				return $new_pos;
			}
		}
	}
	$new_tracking = new trackingFactory();
?>